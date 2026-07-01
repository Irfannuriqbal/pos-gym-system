#!/usr/bin/env python3
"""
🚀 Quick Start Guide - Fake Money Detection API
Panduan praktis untuk memulai dengan API deteksi uang palsu
"""

import requests
import base64
import json
from pathlib import Path

# Configuration
API_URL = "http://localhost:5000"

def example_1_health_check():
    """
    📌 EXAMPLE 1: Health Check
    Periksa apakah API sedang berjalan
    """
    print("\n" + "="*60)
    print("EXAMPLE 1: Health Check")
    print("="*60)
    
    response = requests.get(f"{API_URL}/health")
    print(f"Status Code: {response.status_code}")
    print(f"Response: {json.dumps(response.json(), indent=2)}")


def example_2_api_documentation():
    """
    📌 EXAMPLE 2: API Documentation
    Lihat dokumentasi lengkap dari root endpoint
    """
    print("\n" + "="*60)
    print("EXAMPLE 2: API Documentation")
    print("="*60)
    
    response = requests.get(f"{API_URL}/")
    data = response.json()
    
    print(f"\n📍 Available Endpoints:")
    for endpoint, description in data.get('endpoints', {}).items():
        print(f"   • {endpoint}: {description}")
    
    print(f"\n🚀 Quick Start:")
    print(f"   1. Visit: {API_URL}/webcam-stream")
    print(f"   2. Click 'Mulai Kamera' -> 'Scan Uang'")


def example_3_detector_status():
    """
    📌 EXAMPLE 3: Detector Status
    Cek berapa banyak templates yang sudah dimuat
    """
    print("\n" + "="*60)
    print("EXAMPLE 3: Detector Status")
    print("="*60)
    
    response = requests.get(f"{API_URL}/api/status")
    data = response.json()
    
    print(f"\n✅ API Status: {data['status']}")
    print(f"   • Genuine Templates: {data['detector']['genuine_templates']}")
    print(f"   • Fake Templates: {data['detector']['fake_templates']}")
    print(f"   • Detector Ready: {'YES ✅' if data['detector']['ready'] else 'NO ❌'}")
    
    if not data['detector']['ready']:
        print(f"\n⚠️  Detector Not Ready!")
        print(f"   Add images to:")
        print(f"   • dataset/asli/  (5-10 genuine money photos)")
        print(f"   • dataset/palsu/ (5-10 fake money photos)")


def example_4_scan_with_image_file():
    """
    📌 EXAMPLE 4: Scan Money with Local Image
    Mendeteksi uang dari file lokal dengan base64 encoding
    """
    print("\n" + "="*60)
    print("EXAMPLE 4: Scan Money with Image File")
    print("="*60)
    
    # Cari test image
    test_images = list(Path("test_images").glob("*.jpg"))
    
    if test_images:
        image_path = test_images[0]
        print(f"\n📁 Using image: {image_path}")
        
        # Read and encode image
        with open(image_path, 'rb') as f:
            image_data = f.read()
            image_base64 = base64.b64encode(image_data).decode('utf-8')
        
        # Send to API
        response = requests.post(
            f"{API_URL}/scan-money",
            json={"image_base64": image_base64}
        )
        
        result = response.json()
        
        print(f"\n🔍 Detection Result:")
        print(f"   Status: {result.get('status')} {'✅' if 'Asli' in result.get('status', '') else '❌'}")
        print(f"   Confidence: {(result.get('confidence', 0)*100):.2f}%")
        print(f"   Genuine Score: {result.get('details', {}).get('genuine_score', 0):.2f}")
        print(f"   Fake Score: {result.get('details', {}).get('fake_score', 0):.2f}")
        print(f"   Timestamp: {result.get('timestamp')}")
    else:
        print(f"\n⚠️  No test images found in test_images/")
        print(f"   Provide an image path manually to test")


def example_5_scan_with_webcam():
    """
    📌 EXAMPLE 5: Scan Money with Webcam
    Mendeteksi uang langsung dari webcam
    """
    print("\n" + "="*60)
    print("EXAMPLE 5: Scan Money with Webcam (Auto Capture)")
    print("="*60)
    
    print(f"\n📷 Requesting webcam capture from API...")
    print(f"   (Make sure your webcam is connected)")
    
    response = requests.post(f"{API_URL}/scan-money", json={})
    
    if response.status_code == 200:
        result = response.json()
        
        if result.get('status') != 'Error':
            print(f"\n✅ Webcam capture successful!")
            print(f"   Status: {result.get('status')}")
            print(f"   Confidence: {(result.get('confidence', 0)*100):.2f}%")
        else:
            print(f"\n❌ Error: {result.get('message')}")
    else:
        print(f"\n❌ Request failed: {response.status_code}")


def example_6_integration_example():
    """
    📌 EXAMPLE 6: Integration Example
    Contoh kode untuk integrasi dengan aplikasi lain
    """
    print("\n" + "="*60)
    print("EXAMPLE 6: Integration Example (Python)")
    print("="*60)
    
    code = '''
import requests
import base64

class MoneyDetector:
    def __init__(self, api_url="http://localhost:5000"):
        self.api_url = api_url
    
    def detect_from_file(self, image_path):
        """Deteksi uang dari file"""
        with open(image_path, 'rb') as f:
            image_base64 = base64.b64encode(f.read()).decode('utf-8')
        
        response = requests.post(
            f"{self.api_url}/scan-money",
            json={"image_base64": image_base64}
        )
        
        return response.json()
    
    def detect_from_webcam(self):
        """Deteksi uang dari webcam"""
        response = requests.post(
            f"{self.api_url}/scan-money",
            json={}
        )
        return response.json()
    
    def is_fake(self, detection_result):
        """Check apakah uang palsu"""
        return "Palsu" in detection_result.get("status", "")

# Usage
detector = MoneyDetector()
result = detector.detect_from_webcam()

if detector.is_fake(result):
    print(f"ALERT: Fake money detected! (confidence: {result['confidence']*100:.2f}%)")
else:
    print(f"OK: Money appears genuine (confidence: {result['confidence']*100:.2f}%)")
    '''
    
    print(f"\n{code}")


def example_7_php_integration():
    """
    📌 EXAMPLE 7: PHP Integration
    Contoh kode untuk integrasi dengan Laravel
    """
    print("\n" + "="*60)
    print("EXAMPLE 7: Integration Example (PHP/Laravel)")
    print("="*60)
    
    code = '''
// app/Services/MoneyDetectionService.php
<?php

namespace App\\Services;

use Illuminate\\Support\\Facades\\Http;
use Illuminate\\Support\\Facades\\Log;

class MoneyDetectionService
{
    protected $apiUrl = 'http://localhost:5000';
    
    public function detectMoney($imagePath)
    {
        try {
            // Read and encode image
            $imageData = file_get_contents($imagePath);
            $base64Image = base64_encode($imageData);
            
            // Call API
            $response = Http::post("{$this->apiUrl}/scan-money", [
                'image_base64' => $base64Image
            ]);
            
            $result = $response->json();
            
            // Log detection
            Log::info('Money Detection', [
                'status' => $result['status'],
                'confidence' => $result['confidence'],
                'timestamp' => now()
            ]);
            
            return $result;
        } catch (\\Exception $e) {
            Log::error('Money Detection Error', ['error' => $e->getMessage()]);
            return null;
        }
    }
    
    public function isFake($result)
    {
        return strpos($result['status'], 'Palsu') !== false;
    }
}

// Usage dalam Controller
class PaymentController extends Controller
{
    public function validateMoney(MoneyDetectionService $detector)
    {
        $result = $detector->detectMoney(storage_path('temp_money.jpg'));
        
        if ($detector->isFake($result)) {
            return response()->json([
                'success' => false,
                'message' => 'Fake money detected!'
            ], 403);
        }
        
        // Process payment
        return response()->json(['success' => true]);
    }
}
    '''
    
    print(f"\n{code}")


def example_8_error_handling():
    """
    📌 EXAMPLE 8: Error Handling
    Contoh penanganan error
    """
    print("\n" + "="*60)
    print("EXAMPLE 8: Error Handling")
    print("="*60)
    
    print(f"\n❌ Invalid base64 image:")
    response = requests.post(
        f"{API_URL}/scan-money",
        json={"image_base64": "invalid!!!"}
    )
    print(f"   Status: {response.status_code}")
    print(f"   Response: {json.dumps(response.json(), indent=6)}")
    
    print(f"\n❌ Invalid endpoint:")
    response = requests.get(f"{API_URL}/invalid-endpoint")
    print(f"   Status: {response.status_code}")
    print(f"   Response: {json.dumps(response.json(), indent=6)}")


def example_9_performance_testing():
    """
    📌 EXAMPLE 9: Performance Testing
    Test performa API
    """
    print("\n" + "="*60)
    print("EXAMPLE 9: Performance Testing")
    print("="*60)
    
    import time
    
    test_cases = [
        ("Health Check", "GET", "/health"),
        ("API Status", "GET", "/api/status"),
        ("Webcam Scan", "POST", "/scan-money"),
    ]
    
    print(f"\n⏱️  Response Time Measurements:\n")
    
    for name, method, endpoint in test_cases:
        start = time.time()
        
        try:
            if method == "GET":
                requests.get(f"{API_URL}{endpoint}", timeout=5)
            else:
                requests.post(f"{API_URL}{endpoint}", json={}, timeout=5)
            
            elapsed = (time.time() - start) * 1000  # Convert to ms
            print(f"   {name:<20} {elapsed:>7.2f} ms  ✅")
        except Exception as e:
            print(f"   {name:<20} Error: {str(e)}")


def example_10_recommended_workflow():
    """
    📌 EXAMPLE 10: Recommended Workflow
    Workflow yang direkomendasikan untuk production
    """
    print("\n" + "="*60)
    print("EXAMPLE 10: Recommended Workflow")
    print("="*60)
    
    workflow = '''
1. SETUP (Lakukan sekali)
   ├─ Install dependencies: pip install -r requirements.txt
   ├─ Persiapkan dataset:
   │  ├─ dataset/asli/ (10+ genuine photos)
   │  └─ dataset/palsu/ (10+ fake photos)
   └─ Start API: python app.py

2. TESTING (Sebelum production)
   ├─ Run automated tests: python test_api.py
   ├─ Test webcam functionality
   ├─ Verify response format
   └─ Check performance metrics

3. DEPLOYMENT
   ├─ Set FLASK_ENV=production
   ├─ Use production server (Gunicorn/uWSGI)
   ├─ Enable HTTPS
   └─ Setup monitoring

4. MONITORING
   ├─ Track API response times
   ├─ Monitor error rates
   ├─ Log all detections
   └─ Alert on failures

5. MAINTENANCE
   ├─ Review detection logs weekly
   ├─ Update dataset dengan gambar baru
   ├─ Fine-tune threshold values
   └─ Handle edge cases

PRODUCTION CHECKLIST:
   ✅ Dataset prepared (15+ images each category)
   ✅ All tests passing (test_api.py)
   ✅ Performance acceptable (<500ms response)
   ✅ Error handling implemented
   ✅ Logging enabled
   ✅ Security headers configured
   ✅ CORS properly configured
   ✅ Database integration ready
   '''
    
    print(f"\n{workflow}")


def main():
    """Main menu"""
    print("\n" + "="*60)
    print("🚀 FAKE MONEY DETECTION API - QUICK START GUIDE")
    print("="*60)
    
    examples = [
        ("Health Check", example_1_health_check),
        ("API Documentation", example_2_api_documentation),
        ("Detector Status", example_3_detector_status),
        ("Scan with Image File", example_4_scan_with_image_file),
        ("Scan with Webcam", example_5_scan_with_webcam),
        ("Python Integration", example_6_integration_example),
        ("PHP/Laravel Integration", example_7_php_integration),
        ("Error Handling", example_8_error_handling),
        ("Performance Testing", example_9_performance_testing),
        ("Recommended Workflow", example_10_recommended_workflow),
    ]
    
    print("\n📚 Available Examples:\n")
    for i, (name, _) in enumerate(examples, 1):
        print(f"   {i}. {name}")
    
    print("\n" + "-"*60)
    
    # Run all examples
    for name, example_func in examples:
        try:
            example_func()
        except Exception as e:
            print(f"\n❌ Error in {name}: {str(e)}")
    
    print("\n" + "="*60)
    print("✨ Quick Start Guide Complete!")
    print("="*60)
    print("\n📖 Next Steps:")
    print("   1. Read full documentation: README_FAKE_MONEY.md")
    print("   2. Start API: python app.py")
    print("   3. Visit: http://localhost:5000/webcam-stream")
    print("   4. Run tests: python test_api.py")
    print("\n")


if __name__ == '__main__':
    main()
