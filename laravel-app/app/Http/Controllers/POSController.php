<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\FakeMoneyLog;
use App\Models\SecurityLog;
use App\Http\Requests\StoreTransactionItemRequest;
use App\Http\Requests\CompleteTransactionRequest;
use App\Http\Requests\RemoveTransactionItemRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class POSController extends Controller
{
    /**
     * Show POS page
     */
    public function index()
    {
        $products = Product::all();
        return view('kasir.pos.index', ['products' => $products]);
    }

    /**
     * Create new transaction
     */
    public function createTransaction()
    {
        \Log::info('POS createTransaction called', [
            'user_id' => auth()->id(),
            'user_role' => auth()->user()->role ?? 'none'
        ]);

        $transaction = Transaction::create([
            'transaction_number' => Transaction::generateTransactionNumber(),
            'cashier_id' => auth()->id(),
            'subtotal' => 0,
            'total' => 0,
            'payment_status' => 'pending',
        ]);

        return response()->json($transaction);
    }

    /**
     * Add item to cart/transaction
     */
    public function addItem(StoreTransactionItemRequest $request)
    {
        \Log::info('POS addItem called', [
            'user_id' => auth()->id(),
            'request_data' => $request->all()
        ]);

        $validated = $request->validated();

        $transaction = Transaction::findOrFail($validated['transaction_id']);
        $product = Product::findOrFail($validated['product_id']);
        $validPrice = Product::getValidPrice($validated['product_id']);

        // Check if item already in cart
        $existingDetail = $transaction->details()
            ->where('product_id', $validated['product_id'])
            ->first();

        if ($existingDetail) {
            $existingDetail->quantity += $validated['quantity'];
            $existingDetail->price = $validPrice;
            $existingDetail->subtotal = $validPrice * $existingDetail->quantity;
            $existingDetail->save();
        } else {
            TransactionDetail::create([
                'transaction_id' => $validated['transaction_id'],
                'product_id' => $validated['product_id'],
                'quantity' => $validated['quantity'],
                'price' => $validPrice,
                'subtotal' => $validPrice * $validated['quantity'],
            ]);
        }

        // Recalculate total
        $transaction->calculateTotal();
        $transaction->save();

        // Log action
        SecurityLog::logEvent(
            'Item Added to Transaction',
            "Product {$product->name} x{$validated['quantity']} added to transaction {$transaction->transaction_number}",
            'info',
            'pos_system'
        );

        return response()->json([
            'success' => true,
            'transaction' => $transaction,
            'total' => $transaction->total,
        ]);
    }

    /**
     * Remove item from cart
     */
    public function removeItem(RemoveTransactionItemRequest $request)
    {
        $validated = $request->validated();
        $detail = TransactionDetail::findOrFail($validated['detail_id']);
        $transaction = $detail->transaction;

        // Log action
        SecurityLog::logEvent(
            'Item Removed from Transaction',
            "Item {$detail->product->name} removed from transaction {$transaction->transaction_number}",
            'info',
            'pos_system'
        );

        $detail->delete();
        $transaction->calculateTotal();
        $transaction->save();

        return response()->json([
            'success' => true,
            'total' => $transaction->total,
        ]);
    }

    /**
     * Complete transaction
     */
    public function completeTransaction(CompleteTransactionRequest $request)
    {
        $validated = $request->validated();
        $transaction = Transaction::findOrFail($validated['transaction_id']);

        // Final calculation with security check
        $transaction->calculateTotal();
        $transaction->payment_method = $validated['payment_method'];
        $transaction->payment_status = 'completed';
        $transaction->save();

        // Log transaction completion
        SecurityLog::logEvent(
            'Transaction Completed',
            "Transaction {$transaction->transaction_number} completed. Total: Rp " . number_format($transaction->total, 0, ',', '.'),
            'info',
            'pos_system'
        );

        return response()->json([
            'success' => true,
            'transaction' => $transaction,
            'receipt_url' => route('kasir-pos-print-receipt', $transaction->id),
        ]);
    }

    /**
     * Print receipt
     */
    public function printReceipt($transactionId)
    {
        $transaction = Transaction::with('details.product', 'cashier')
            ->findOrFail($transactionId);

        // Security: Verify ownership
        if ($transaction->cashier_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response('Unauthorized', 403);
        }

        return view('kasir.pos.receipt', ['transaction' => $transaction]);
    }

    /**
     * Get transaction history
     */
    public function history()
    {
        $transactions = Transaction::with('details.product', 'cashier')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('kasir.pos.history', ['transactions' => $transactions]);
    }

    /**
     * Get transaction details for API
     */
    public function getTransaction($transactionId)
    {
        $transaction = Transaction::with('details.product', 'cashier')
            ->findOrFail($transactionId);

        // Security: Verify ownership or admin
        if ($transaction->cashier_id !== auth()->id() && !auth()->user()->isAdmin()) {
            SecurityLog::logEvent(
                'Unauthorized Transaction Access',
                "User attempted to access transaction {$transactionId}",
                'danger',
                'pos_system',
                true
            );
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($transaction);
    }
}
