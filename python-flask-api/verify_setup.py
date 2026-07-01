#!/usr/bin/env python3
"""
✅ SETUP VERIFICATION SCRIPT
Verifies Flask API installation and configuration
"""

import sys
import os
from pathlib import Path

def check_python_version():
    """Check Python version"""
    print("\n" + "="*60)
    print("1️⃣  PYTHON VERSION")
    print("="*60)
    
    version = sys.version_info
    print(f"Python: {version.major}.{version.minor}.{version.micro}")
    
    if version.major < 3 or (version.major == 3 and version.minor < 7):
        print("❌ Python 3.7+ required")
        return False
    
    print("✅ Python version OK")
    return True


def check_dependencies():
    """Check if all required packages are installed"""
    print("\n" + "="*60)
    print("2️⃣  DEPENDENCIES")
    print("="*60)
    
    packages = {
        'flask': 'Flask==2.3.0',
        'flask_cors': 'flask-cors==4.0.0',
        'cv2': 'opencv-python==4.8.0.76',
        'numpy': 'numpy==1.24.0',
    }
    
    all_ok = True
    for pkg, spec in packages.items():
        try:
            if pkg == 'cv2':
                import cv2
                version = cv2.__version__
            elif pkg == 'flask_cors':
                import flask_cors
                version = "installed"
            else:
                mod = __import__(pkg)
                version = mod.__version__ if hasattr(mod, '__version__') else "installed"
            
            print(f"✅ {spec:<35} ({version})")
        except ImportError as e:
            print(f"❌ {spec:<35} NOT INSTALLED")
            all_ok = False
    
    if not all_ok:
        print("\n💡 Install missing packages:")
        print("   pip install -r requirements.txt")
    
    return all_ok


def check_dataset():
    """Check if dataset directories exist and have images"""
    print("\n" + "="*60)
    print("3️⃣  DATASET CONFIGURATION")
    print("="*60)
    
    dataset_dir = Path("dataset")
    asli_dir = dataset_dir / "asli"
    palsu_dir = dataset_dir / "palsu"
    
    all_ok = True
    
    # Check directories
    for dirname, dirpath in [("Genuine (asli)", asli_dir), ("Fake (palsu)", palsu_dir)]:
        if dirpath.exists():
            images = list(dirpath.glob("*.jpg")) + list(dirpath.glob("*.png"))
            count = len(images)
            status = "✅" if count > 0 else "⚠️"
            print(f"{status} {dirname:<20} {count} images")
            
            if count == 0:
                all_ok = False
        else:
            print(f"❌ {dirname:<20} directory not found")
            all_ok = False
    
    if not all_ok:
        print("\n💡 Create dataset directories:")
        print("   mkdir -p dataset/asli")
        print("   mkdir -p dataset/palsu")
        print("   # Add 5-10 image files to each directory")
    
    return all_ok


def check_api_structure():
    """Check if main API files exist"""
    print("\n" + "="*60)
    print("4️⃣  API FILES")
    print("="*60)
    
    files = {
        "app.py": "Main Flask application",
        "requirements.txt": "Python dependencies",
        "test_api.py": "Test suite",
        "quick_start.py": "Quick start examples",
        "README_FAKE_MONEY.md": "API documentation",
        "TROUBLESHOOTING.md": "Troubleshooting guide",
    }
    
    all_ok = True
    for filename, description in files.items():
        filepath = Path(filename)
        if filepath.exists():
            size = filepath.stat().st_size
            print(f"✅ {filename:<25} ({size:,} bytes) - {description}")
        else:
            print(f"❌ {filename:<25} NOT FOUND - {description}")
            all_ok = False
    
    return all_ok


def check_port():
    """Check if port 5000 is available"""
    print("\n" + "="*60)
    print("5️⃣  PORT AVAILABILITY")
    print("="*60)
    
    import socket
    
    port = 5000
    sock = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
    
    try:
        result = sock.connect_ex(('127.0.0.1', port))
        if result == 0:
            print(f"⚠️  Port {port} is already in use")
            print(f"   Another process is using this port")
            print(f"   Options:")
            print(f"   1. Kill existing process")
            print(f"   2. Use different port in app.py")
            return False
        else:
            print(f"✅ Port {port} is available")
            return True
    finally:
        sock.close()


def check_opencv_webcam():
    """Check if OpenCV can access webcam"""
    print("\n" + "="*60)
    print("6️⃣  WEBCAM ACCESS")
    print("="*60)
    
    try:
        import cv2
        
        cap = cv2.VideoCapture(0)
        
        if cap.isOpened():
            ret, frame = cap.read()
            cap.release()
            
            if ret:
                print("✅ Webcam detected and working")
                return True
            else:
                print("⚠️  Webcam found but not responding")
                print("   Possible causes:")
                print("   - Another app using webcam")
                print("   - Camera warming up needed")
                return False
        else:
            print("⚠️  No webcam detected")
            print("   Possible causes:")
            print("   - Webcam not connected")
            print("   - Incorrect permissions (Linux)")
            print("   - Driver not installed")
            print("   - Camera disabled in BIOS")
            return False
    except ImportError:
        print("❌ OpenCV not installed")
        return False


def summary_report(results):
    """Print summary report"""
    print("\n" + "="*60)
    print("📊 VERIFICATION SUMMARY")
    print("="*60)
    
    checks = [
        ("Python Version", results[0]),
        ("Dependencies", results[1]),
        ("Dataset", results[2]),
        ("API Files", results[3]),
        ("Port 5000", results[4]),
        ("Webcam", results[5]),
    ]
    
    passed = sum(1 for _, result in checks if result)
    total = len(checks)
    
    for name, result in checks:
        status = "✅ PASS" if result else "❌ FAIL"
        print(f"{status:<10} {name}")
    
    print("\n" + "-"*60)
    print(f"Score: {passed}/{total} checks passed")
    
    if passed == total:
        print("\n🎉 ALL CHECKS PASSED! Ready to start API")
        print("\n   python app.py")
    elif passed >= 4:
        print("\n⚠️  MOST CHECKS PASSED")
        print("   Fix failing items above, then start:")
        print("   python app.py")
    else:
        print("\n❌ CRITICAL ISSUES FOUND")
        print("   Fix items above before starting API")


def next_steps():
    """Print next steps"""
    print("\n" + "="*60)
    print("📋 NEXT STEPS")
    print("="*60)
    
    steps = [
        ("Verify Setup", "Run this script again to confirm all checks pass"),
        ("Prepare Dataset", "Add 5-10 money images to dataset/asli/ and dataset/palsu/"),
        ("Start API", "python app.py"),
        ("Test API", "python quick_start.py (in another terminal)"),
        ("View Docs", "Read DOCUMENTATION_INDEX.md for full guide"),
        ("Integrate", "Connect from Laravel using quick_start.py examples"),
    ]
    
    for i, (step, description) in enumerate(steps, 1):
        print(f"{i}. {step:<20} - {description}")


def main():
    """Run all checks"""
    print("\n" + "🚀 "*20)
    print("FAKE MONEY DETECTION API - SETUP VERIFICATION")
    print("🚀 "*20)
    
    results = [
        check_python_version(),
        check_dependencies(),
        check_dataset(),
        check_api_structure(),
        check_port(),
        check_opencv_webcam(),
    ]
    
    summary_report(results)
    next_steps()
    
    print("\n" + "="*60)
    print("✨ Verification Complete!")
    print("="*60 + "\n")


if __name__ == '__main__':
    main()
