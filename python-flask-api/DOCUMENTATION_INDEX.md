# 📚 Flask API Documentation Index

## Panduan Lengkap - Fake Money Detection System

---

## 📖 Documentation Files

### 1. **README_FAKE_MONEY.md** (Main Documentation)

- **Purpose**: Complete API reference and setup guide
- **Contents**:
  - 🎯 Feature overview
  - 📦 Installation & setup
  - 🔌 6 API endpoints with examples
  - 📊 Request/response formats
  - 🖼️ Dataset preparation
  - ⚡ Performance optimization
  - 🐛 Troubleshooting
  - 🔗 Laravel integration
- **Read this first** for comprehensive understanding

### 2. **quick_start.py** (Executable Examples)

- **Purpose**: 10 practical, runnable examples
- **Contents**:
  - Health check example
  - API documentation retrieval
  - Detector status checking
  - Image-based detection
  - Webcam detection
  - Python integration code
  - PHP/Laravel integration code
  - Error handling patterns
  - Performance testing
  - Recommended workflow
- **Run this** to test API: `python quick_start.py`

### 3. **TROUBLESHOOTING.md** (Problem Solving)

- **Purpose**: Solutions for common issues
- **Contents**:
  - Installation problems (modules, permissions)
  - API errors (CORS, 500 errors, ports)
  - Webcam issues (detection, streaming, freezing)
  - Detection accuracy problems
  - Performance issues
  - Integration issues (Laravel connection)
  - FAQ with 10 common questions
  - Getting help section
- **Consult this** when you encounter errors

### 4. **test_api.py** (Automated Testing)

- **Purpose**: Comprehensive test suite
- **Contents**:
  - 8+ test functions
  - Performance metrics
  - CSV result logging
  - Integration tests
- **Run this** for validation: `python test_api.py`

### 5. **app.py** (Source Code)

- **Purpose**: Main API implementation
- **Key Components**:
  - FakeMoneyDetector class
  - 6 API endpoints
  - WebcamCapture utilities
  - Error handling
- **Modify this** for customization

### 6. **requirements.txt** (Dependencies)

- **Purpose**: Python package specifications
- **Packages**:
  - Flask (web framework)
  - OpenCV (image processing)
  - NumPy (array operations)
  - flask-cors (cross-origin support)

---

## 🚀 Quick Start (5 Minutes)

### Step 1: Install Dependencies

```bash
cd python-flask-api
pip install -r requirements.txt
```

### Step 2: Prepare Dataset

```bash
mkdir -p dataset/asli dataset/palsu
# Add 5-10 genuine money images to dataset/asli/
# Add 5-10 fake money images to dataset/palsu/
```

### Step 3: Start API

```bash
python app.py
# API runs at http://localhost:5000
```

### Step 4: Test API

```bash
# In another terminal:
python quick_start.py
```

### Step 5: View Results

- Check console output for test results
- Visit http://localhost:5000/webcam-stream for live demo
- Review test results in console

---

## 📊 API Endpoints Overview

| Endpoint                 | Method | Purpose              | Input                     | Output                                 |
| ------------------------ | ------ | -------------------- | ------------------------- | -------------------------------------- |
| `/health`                | GET    | Health check         | -                         | `{"status": "ok"}`                     |
| `/api/status`            | GET    | Detector info        | -                         | Templates count, ready status          |
| `/api/detect-fake-money` | POST   | File-based detection | `{"image_path": "..."}`   | Detection result + confidence          |
| `/scan-money`            | POST   | Webcam detection     | `{"image_base64": "..."}` | `{"status": "...", "confidence": 0-1}` |
| `/webcam/stream`         | GET    | Live video stream    | -                         | MJPEG stream (video/x-motion-jpeg)     |
| `/api/webcam-capture`    | POST   | Capture frame        | -                         | `{"frame": "base64_string"}`           |

---

## 🛠️ Integration Guide

### PHP/Laravel Integration

```php
use Illuminate\Support\Facades\Http;

$response = Http::post('http://localhost:5000/scan-money', [
    'image_base64' => base64_encode(file_get_contents($imagePath))
]);

$result = $response->json();

if (strpos($result['status'], 'Palsu') !== false) {
    // Handle fake money
}
```

### Python Integration

```python
import requests
import base64

response = requests.post('http://localhost:5000/scan-money',
    json={'image_base64': base64.b64encode(open(image, 'rb').read()).decode()}
)

result = response.json()
if 'Palsu' in result['status']:
    print("ALERT: Fake money detected!")
```

### JavaScript/Frontend Integration

```javascript
fetch("http://localhost:5000/scan-money", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({
    image_base64: base64Image,
  }),
})
  .then((r) => r.json())
  .then((result) => {
    console.log("Status:", result.status);
    console.log("Confidence:", result.confidence * 100 + "%");
  });
```

---

## 📈 Directory Structure

```
pos-gym-system/
├── python-flask-api/
│   ├── app.py                       # Main API application
│   ├── test_api.py                  # Test suite
│   ├── quick_start.py               # Quick start examples ⭐
│   ├── requirements.txt             # Python dependencies
│   ├── README_FAKE_MONEY.md         # Full documentation
│   ├── TROUBLESHOOTING.md           # Problem solving guide ⭐
│   ├── DOCUMENTATION_INDEX.md       # This file
│   └── dataset/                     # Money images (you add these)
│       ├── asli/                    # Genuine money photos
│       └── palsu/                   # Fake money photos
└── ...
```

---

## ✅ Checklist for Success

### Before Starting

- [ ] Python 3.7+ installed
- [ ] pip and virtualenv available
- [ ] Webcam available (for live demo)

### Installation

- [ ] Dependencies installed: `pip install -r requirements.txt`
- [ ] Dataset directories created: `dataset/asli/`, `dataset/palsu/`
- [ ] Sample images added (5-10 per category)

### Testing

- [ ] API starts without errors: `python app.py`
- [ ] Health check works: `curl http://localhost:5000/health`
- [ ] Status shows templates ready: `curl http://localhost:5000/api/status`
- [ ] Tests pass: `python test_api.py`

### Integration

- [ ] Laravel can connect to API
- [ ] Base64 encoding/decoding works
- [ ] Detection results stored in database
- [ ] Audit logging records fake money detections

### Production

- [ ] Security headers configured
- [ ] API authentication added (API keys)
- [ ] Rate limiting enabled
- [ ] HTTPS/TLS configured
- [ ] Error logging setup
- [ ] Monitoring in place

---

## 🐛 Troubleshooting Quick Links

| Issue                                        | Solution                                                               |
| -------------------------------------------- | ---------------------------------------------------------------------- |
| `ModuleNotFoundError: No module named 'cv2'` | [See Installation Issues](TROUBLESHOOTING.md#installation-issues)      |
| `Address already in use` (port 5000)         | [See API Runtime Errors](TROUBLESHOOTING.md#api-runtime-errors)        |
| Webcam not detected                          | [See Webcam Problems](TROUBLESHOOTING.md#webcam-problems)              |
| Detection always same result                 | [See Detection Accuracy](TROUBLESHOOTING.md#detection-accuracy-issues) |
| API slow (>2 seconds)                        | [See Performance Issues](TROUBLESHOOTING.md#performance-issues)        |
| Laravel can't connect                        | [See Integration Issues](TROUBLESHOOTING.md#integration-issues)        |

---

## 📚 Learning Path

### For Beginners:

1. Read **README_FAKE_MONEY.md** - sections 1-3
2. Run **quick_start.py** - run all examples
3. Try **test_api.py** - understand test framework
4. Read **TROUBLESHOOTING.md** - FAQ section

### For Developers:

1. Study **app.py** - understand FakeMoneyDetector class
2. Review **test_api.py** - learn testing patterns
3. Check **quick_start.py** - integration examples
4. Customize **dataset/** - prepare production data

### For DevOps/Deployment:

1. Review **README_FAKE_MONEY.md** - Performance & Production sections
2. Study **TROUBLESHOOTING.md** - common production issues
3. Configure **app.py** - production settings
4. Setup monitoring - performance tracking

---

## 🔑 Key Features

✅ **Real-time Detection**

- Webcam stream processing
- Sub-500ms response time target
- Live video feed with detection overlay

✅ **Flexible Input**

- File-based image detection
- Webcam frame detection
- Base64-encoded images via API

✅ **Accurate Matching**

- ORB feature extraction
- Template matching algorithm
- Confidence scoring (0-1 range)

✅ **Easy Integration**

- JSON REST API
- CORS enabled for cross-origin
- Flask WSGI compatible
- Works with PHP, Python, JavaScript

✅ **Production Ready**

- Error handling
- Logging support
- Security headers
- Performance optimized

---

## 📞 Support Resources

### Documentation

- Full API Reference: [README_FAKE_MONEY.md](README_FAKE_MONEY.md)
- Troubleshooting: [TROUBLESHOOTING.md](TROUBLESHOOTING.md)
- Code Examples: [quick_start.py](quick_start.py)

### Testing

- Unit Tests: [test_api.py](test_api.py)
- Manual Testing: `curl` commands in docs
- Integration Testing: Laravel HTTP tests

### Code Files

- Main Implementation: [app.py](app.py)
- Dependencies: [requirements.txt](requirements.txt)
- Dataset: `dataset/asli/`, `dataset/palsu/` folders

---

## 🎯 Next Steps

1. **Setup (Today)**
   - Install dependencies
   - Prepare dataset
   - Start API

2. **Testing (Today/Tomorrow)**
   - Run quick_start.py
   - Run test_api.py
   - Verify detection accuracy

3. **Integration (This Week)**
   - Connect from Laravel
   - Test end-to-end flow
   - Audit logging setup

4. **Production (Next Week)**
   - Security hardening
   - Performance testing
   - Deployment preparation

---

## 📝 Version History

| Version | Date | Changes                                    |
| ------- | ---- | ------------------------------------------ |
| 1.0     | 2024 | Initial release with core features         |
| 1.1     | TBD  | Webcam streaming, performance optimization |
| 2.0     | TBD  | Mobile app integration, GPU support        |

---

## 📄 License & Usage

This Flask API is part of the POS-GYM System project.

**Production Use**:

- Add API authentication
- Enable HTTPS
- Implement rate limiting
- Setup monitoring
- Configure error logging

**Development Use**:

- Debug mode enabled
- Local testing
- No authentication required

---

**Last Updated**: 2024
**Documentation Version**: 1.0
**API Version**: 1.0

---

### 💡 Pro Tips

1. **For Testing**: Use `quick_start.py` - all examples in one script
2. **For Production**: Check TROUBLESHOOTING.md FAQ section
3. **For Integration**: Copy code examples from quick_start.py
4. **For Accuracy**: Update dataset monthly with new samples
5. **For Performance**: Monitor FPS and response times

---

**Start Here** → [README_FAKE_MONEY.md](README_FAKE_MONEY.md)

**Questions?** → [TROUBLESHOOTING.md](TROUBLESHOOTING.md)

**Test API** → [quick_start.py](quick_start.py)
