#!/usr/bin/env python3
"""
🧪 Testing Script for Fake Money Detection API
Tests all endpoints and webcam capture functionality
"""

import requests
import json
import cv2
import base64
import time
from pathlib import Path

# Configuration
API_URL = "http://localhost:5000"
TEST_IMAGE_DIR = Path(__file__).parent / "test_images"

# ANSI colors for terminal output
GREEN = '\033[92m'
RED = '\033[91m'
YELLOW = '\033[93m'
BLUE = '\033[94m'
RESET = '\033[0m'
BOLD = '\033[1m'


def print_header(text):
    """Print formatted header"""
    print(f"\n{BOLD}{BLUE}{'='*60}{RESET}")
    print(f"{BOLD}{BLUE}{text}{RESET}")
    print(f"{BOLD}{BLUE}{'='*60}{RESET}\n")


def print_success(text):
    """Print success message"""
    print(f"{GREEN}✅ {text}{RESET}")


def print_error(text):
    """Print error message"""
    print(f"{RED}❌ {text}{RESET}")


def print_info(text):
    """Print info message"""
    print(f"{YELLOW}ℹ️  {text}{RESET}")


def print_result(data, title="Result"):
    """Pretty print JSON result"""
    print(f"\n{BOLD}{title}:{RESET}")
    print(json.dumps(data, indent=2, ensure_ascii=False))


# ============================================================================
# TEST 1: Health Check
# ============================================================================
def test_health_check():
    """Test health endpoint"""
    print_header("TEST 1: Health Check")
    
    try:
        response = requests.get(f"{API_URL}/health")
        if response.status_code == 200:
            print_success("Health check passed")
            print_result(response.json())
            return True
        else:
            print_error(f"Health check failed: {response.status_code}")
            return False
    except Exception as e:
        print_error(f"Connection error: {str(e)}")
        return False


# ============================================================================
# TEST 2: API Status
# ============================================================================
def test_api_status():
    """Test API status endpoint"""
    print_header("TEST 2: API Status")
    
    try:
        response = requests.get(f"{API_URL}/api/status")
        if response.status_code == 200:
            data = response.json()
            print_success("Status retrieved successfully")
            print_result(data)
            
            # Check if detector is ready
            if data['detector']['ready']:
                print_success(f"Detector ready with {data['detector']['genuine_templates']} genuine + "
                            f"{data['detector']['fake_templates']} fake templates")
                return True
            else:
                print_error("Detector not ready - templates not loaded")
                print_info("Add test images to dataset/asli/ and dataset/palsu/ directories")
                return False
        else:
            print_error(f"Status request failed: {response.status_code}")
            return False
    except Exception as e:
        print_error(f"Error: {str(e)}")
        return False


# ============================================================================
# TEST 3: Webcam Capture Test
# ============================================================================
def test_webcam_capture():
    """Test webcam capture and save"""
    print_header("TEST 3: Webcam Capture")
    
    print_info("Attempting to capture from webcam...")
    cap = cv2.VideoCapture(0)
    
    if not cap.isOpened():
        print_error("Cannot open webcam")
        return False, None
    
    # Capture frame
    ret, frame = cap.read()
    cap.release()
    
    if ret and frame is not None:
        # Save captured frame
        TEST_IMAGE_DIR.mkdir(exist_ok=True)
        capture_path = TEST_IMAGE_DIR / f"webcam_capture_{int(time.time())}.jpg"
        cv2.imwrite(str(capture_path), frame)
        print_success(f"Webcam frame captured: {capture_path}")
        return True, frame
    else:
        print_error("Failed to capture from webcam")
        return False, None


# ============================================================================
# TEST 4: Scan Money with Image Base64
# ============================================================================
def test_scan_money_with_image(frame):
    """Test scan-money endpoint with webcam frame"""
    print_header("TEST 4: Scan Money (Webcam Frame)")
    
    if frame is None:
        print_error("No frame to scan")
        return False
    
    try:
        # Convert frame to base64
        _, buffer = cv2.imencode('.jpg', frame)
        image_base64 = base64.b64encode(buffer).decode('utf-8')
        
        # Send to API
        print_info("Sending webcam frame to /scan-money endpoint...")
        response = requests.post(
            f"{API_URL}/scan-money",
            json={"image_base64": image_base64},
            timeout=10
        )
        
        if response.status_code == 200:
            data = response.json()
            print_success("Money scan completed")
            print_result(data, "Detection Result")
            
            # Verify response format
            if 'status' in data:
                if data['status'] in ['Kemungkinan Asli', 'Terindikasi Palsu']:
                    print_success(f"✓ Status: {data['status']}")
                    if 'confidence' in data:
                        print_success(f"✓ Confidence: {(data['confidence']*100):.2f}%")
                    return True
                else:
                    print_error(f"Unexpected status: {data['status']}")
                    return False
            else:
                print_error("Missing 'status' in response")
                return False
        else:
            print_error(f"Request failed: {response.status_code}")
            print_error(response.text)
            return False
            
    except Exception as e:
        print_error(f"Error: {str(e)}")
        return False


# ============================================================================
# TEST 5: Scan Money without Image (Webcam)
# ============================================================================
def test_scan_money_webcam():
    """Test scan-money endpoint with automatic webcam capture"""
    print_header("TEST 5: Scan Money (Auto Webcam)")
    
    try:
        print_info("Sending request to /scan-money (will capture from webcam)...")
        response = requests.post(
            f"{API_URL}/scan-money",
            json={},  # Empty - will trigger webcam capture
            timeout=10
        )
        
        if response.status_code == 200:
            data = response.json()
            print_success("Money scan completed")
            print_result(data, "Detection Result")
            return True
        else:
            print_error(f"Request failed: {response.status_code}")
            return False
            
    except Exception as e:
        print_error(f"Error: {str(e)}")
        return False


# ============================================================================
# TEST 6: Legacy API Endpoint
# ============================================================================
def test_legacy_api(image_path=None):
    """Test legacy /api/detect-fake-money endpoint"""
    print_header("TEST 6: Legacy API Endpoint")
    
    if image_path and Path(image_path).exists():
        print_info(f"Testing with image: {image_path}")
        try:
            response = requests.post(
                f"{API_URL}/api/detect-fake-money",
                json={"image_path": image_path},
                timeout=10
            )
            
            if response.status_code == 200:
                data = response.json()
                print_success("Legacy API call successful")
                print_result(data)
                return True
            else:
                print_error(f"Request failed: {response.status_code}")
                return False
        except Exception as e:
            print_error(f"Error: {str(e)}")
            return False
    else:
        print_info("Skipping legacy API test (no test image path provided)")
        return True


# ============================================================================
# TEST 7: Root Endpoint
# ============================================================================
def test_root_endpoint():
    """Test root endpoint documentation"""
    print_header("TEST 7: Root Endpoint Documentation")
    
    try:
        response = requests.get(f"{API_URL}/")
        if response.status_code == 200:
            data = response.json()
            print_success("Root endpoint accessible")
            print(f"\n{BOLD}Available Endpoints:{RESET}")
            for endpoint, description in data.get('endpoints', {}).items():
                print(f"  • {BLUE}{endpoint}{RESET}: {description}")
            return True
        else:
            print_error(f"Request failed: {response.status_code}")
            return False
    except Exception as e:
        print_error(f"Error: {str(e)}")
        return False


# ============================================================================
# TEST 8: Error Handling
# ============================================================================
def test_error_handling():
    """Test error handling"""
    print_header("TEST 8: Error Handling")
    
    all_passed = True
    
    # Test invalid base64
    print_info("Testing invalid base64 image...")
    try:
        response = requests.post(
            f"{API_URL}/scan-money",
            json={"image_base64": "invalid_base64!!!"},
            timeout=5
        )
        if response.status_code == 400:
            print_success("Invalid base64 properly rejected")
        else:
            print_error(f"Expected 400, got {response.status_code}")
            all_passed = False
    except Exception as e:
        print_error(f"Error: {str(e)}")
        all_passed = False
    
    # Test invalid endpoint
    print_info("Testing invalid endpoint...")
    try:
        response = requests.get(f"{API_URL}/invalid-endpoint")
        if response.status_code == 404:
            print_success("Invalid endpoint properly rejected (404)")
        else:
            print_error(f"Expected 404, got {response.status_code}")
            all_passed = False
    except Exception as e:
        print_error(f"Error: {str(e)}")
        all_passed = False
    
    return all_passed


# ============================================================================
# MAIN TEST RUNNER
# ============================================================================
def main():
    """Run all tests"""
    print(f"\n{BOLD}{BLUE}")
    print("╔════════════════════════════════════════════════════════════╗")
    print("║   🔍 FAKE MONEY DETECTION API - TEST SUITE 🔍             ║")
    print("║                                                            ║")
    print(f"║   Testing: {API_URL:<42} ║")
    print("╚════════════════════════════════════════════════════════════╝")
    print(f"{RESET}")
    
    results = {}
    
    # Test 1: Health Check
    results['Health Check'] = test_health_check()
    
    if not results['Health Check']:
        print_error("API is not running. Please start the Flask app first.")
        print_info("Run: python app.py")
        return
    
    # Test 2: API Status
    results['API Status'] = test_api_status()
    
    # Test 3: Webcam Capture
    success, frame = test_webcam_capture()
    results['Webcam Capture'] = success
    
    # Test 4: Scan with Image
    if frame is not None:
        results['Scan Money (Image)'] = test_scan_money_with_image(frame)
    else:
        print_info("Skipping scan test (no webcam frame)")
    
    # Test 5: Scan with Auto Webcam
    results['Scan Money (Auto)'] = test_scan_money_webcam()
    
    # Test 6: Legacy API
    results['Legacy API'] = test_legacy_api()
    
    # Test 7: Root Endpoint
    results['Root Endpoint'] = test_root_endpoint()
    
    # Test 8: Error Handling
    results['Error Handling'] = test_error_handling()
    
    # Print Summary
    print_header("TEST SUMMARY")
    passed = sum(1 for v in results.values() if v)
    total = len(results)
    
    for test_name, result in results.items():
        status = f"{GREEN}✓ PASS{RESET}" if result else f"{RED}✗ FAIL{RESET}"
        print(f"  {status}  {test_name}")
    
    print(f"\n{BOLD}Total: {passed}/{total} tests passed{RESET}")
    
    if passed == total:
        print(f"\n{GREEN}{BOLD}🎉 All tests passed!{RESET}\n")
    else:
        print(f"\n{RED}{BOLD}⚠️  Some tests failed.{RESET}\n")
    
    # Provide next steps
    print_header("NEXT STEPS")
    print(f"{BLUE}1. Webcam Scanner:{RESET}")
    print(f"   Open: http://localhost:5000/webcam-stream")
    print(f"\n{BLUE}2. API Documentation:{RESET}")
    print(f"   GET  http://localhost:5000/")
    print(f"   GET  http://localhost:5000/api/status")
    print(f"\n{BLUE}3. Add Dataset Images:{RESET}")
    print(f"   Place genuine bills: dataset/asli/")
    print(f"   Place fake bills: dataset/palsu/")
    print(f"\n{BLUE}4. Integration:{RESET}")
    print(f"   Use /scan-money endpoint in your app")
    print()


if __name__ == '__main__':
    main()
