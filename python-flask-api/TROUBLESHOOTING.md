# 🔧 TROUBLESHOOTING GUIDE - Fake Money Detection API

## Panduan Mengatasi Masalah Umum

---

## Table of Contents

1. [Installation Issues](#installation-issues)
2. [API Runtime Errors](#api-runtime-errors)
3. [Webcam Problems](#webcam-problems)
4. [Detection Accuracy Issues](#detection-accuracy-issues)
5. [Performance Issues](#performance-issues)
6. [Integration Issues](#integration-issues)
7. [FAQ & Common Questions](#faq--common-questions)

---

## Installation Issues

### ❌ Problem: `ModuleNotFoundError: No module named 'cv2'`

**Cause**: OpenCV not installed or wrong Python environment

**Solutions**:

1. **Install OpenCV properly**:

   ```bash
   pip install opencv-python opencv-contrib-python
   ```

2. **Use correct Python environment**:

   ```bash
   # Check Python version (must be 3.7+)
   python --version

   # Create virtual environment if needed
   python -m venv venv
   source venv/bin/activate  # On Windows: venv\Scripts\activate
   ```

3. **Install from requirements.txt**:

   ```bash
   pip install -r requirements.txt
   ```

4. **For Raspberry Pi / ARM devices**:
   ```bash
   sudo apt-get install python3-opencv
   pip install opencv-python-headless
   ```

---

### ❌ Problem: `ModuleNotFoundError: No module named 'flask'`

**Solutions**:

1. **Install Flask**:

   ```bash
   pip install Flask==2.3.0 flask-cors==4.0.0
   ```

2. **Verify installation**:
   ```bash
   python -c "import flask; print(flask.__version__)"
   ```

---

### ❌ Problem: `Permission Denied` when accessing webcam

**Cause**: User permissions or driver issues

**Solutions**:

**Linux**:

```bash
# Add current user to video group
sudo usermod -a -G video $USER
# Log out and log back in
```

**Windows**:

- Ensure camera permissions are enabled in Settings → Privacy → Camera
- Restart the application

**macOS**:

- Grant permission when prompted
- Check Security & Privacy → Camera

---

## API Runtime Errors

### ❌ Problem: `Address already in use` (Port 5000)

**Cause**: Another process using port 5000

**Solutions**:

1. **Find and kill process**:

   ```bash
   # Linux/macOS
   lsof -i :5000
   kill -9 <PID>

   # Windows
   netstat -ano | findstr :5000
   taskkill /PID <PID> /F
   ```

2. **Use different port**:
   ```bash
   # In app.py, change:
   if __name__ == '__main__':
       app.run(host='0.0.0.0', port=5001, debug=True)  # Changed from 5000
   ```

---

### ❌ Problem: `CORS error` when calling from Laravel

**Error Message**: `No 'Access-Control-Allow-Origin' header`

**Cause**: CORS not properly configured

**Solutions**:

1. **Check Flask-CORS is enabled in app.py**:

   ```python
   from flask_cors import CORS
   app = Flask(__name__)
   CORS(app)  # This should be present
   ```

2. **Configure specific origins**:

   ```python
   CORS(app, resources={
       r"/api/*": {"origins": "http://localhost:8000"},
       r"/scan-money": {"origins": "*"}
   })
   ```

3. **Add CORS headers manually**:
   ```python
   @app.after_request
   def after_request(response):
       response.headers.add('Access-Control-Allow-Origin', '*')
       response.headers.add('Access-Control-Allow-Headers', 'Content-Type')
       response.headers.add('Access-Control-Allow-Methods', 'GET,POST')
       return response
   ```

---

### ❌ Problem: `500 Internal Server Error`

**Cause**: Unhandled exception in API

**Solutions**:

1. **Enable debug mode** (development only):

   ```bash
   export FLASK_ENV=development
   python app.py
   ```

2. **Check logs for error details**:

   ```bash
   # Error will be printed to console when debug=True
   ```

3. **Common causes**:
   - Dataset directory not found: `mkdir -p dataset/{asli,palsu}`
   - No templates loaded: Check dataset/ has images
   - Invalid base64 input: Ensure valid image encoding

---

### ❌ Problem: API returns `{"error": "Detector not ready"}`

**Cause**: Dataset not properly loaded

**Solutions**:

1. **Create dataset directories**:

   ```bash
   mkdir -p python-flask-api/dataset/asli
   mkdir -p python-flask-api/dataset/palsu
   ```

2. **Add sample images**:
   - Place 5-10 genuine money photos in `dataset/asli/`
   - Place 5-10 fake money photos in `dataset/palsu/`
   - Supported formats: JPG, PNG, BMP

3. **Restart API** to reload templates:

   ```bash
   # Stop: Ctrl+C
   # Restart: python app.py
   ```

4. **Verify templates loaded**:

   ```bash
   curl http://localhost:5000/api/status

   # Should show:
   # {"genuine_templates": 5, "fake_templates": 5, "ready": true}
   ```

---

## Webcam Problems

### ❌ Problem: Webcam not detected

**Cause**: Webcam not connected or driver issues

**Solutions**:

1. **Test webcam manually**:

   ```python
   import cv2
   cap = cv2.VideoCapture(0)
   ret, frame = cap.read()
   print(f"Webcam working: {ret}")
   cap.release()
   ```

2. **Try different camera IDs** (if multiple cameras):

   ```python
   for i in range(10):
       cap = cv2.VideoCapture(i)
       if cap.isOpened():
           print(f"Camera found at index: {i}")
           cap.release()
   ```

3. **Check permissions** (see Installation Issues)

4. **Update drivers**:
   - Windows: Device Manager → Camera → Update Driver
   - Linux: `sudo apt-get install cheese` to test camera
   - macOS: System Preferences → Security & Privacy → Camera

---

### ❌ Problem: Webcam freezes or gives black frames

**Cause**: Camera initialization timeout

**Solutions**:

1. **Wait for camera warmup**:

   ```python
   import cv2
   cap = cv2.VideoCapture(0)

   # Warm up camera (read 30 frames)
   for _ in range(30):
       ret, frame = cap.read()
   ```

2. **Check camera properties**:

   ```python
   cap = cv2.VideoCapture(0)
   width = cap.get(cv2.CAP_PROP_FRAME_WIDTH)
   height = cap.get(cv2.CAP_PROP_FRAME_HEIGHT)
   fps = cap.get(cv2.CAP_PROP_FPS)
   print(f"Resolution: {width}x{height}, FPS: {fps}")
   ```

3. **Adjust resolution**:
   ```python
   cap.set(cv2.CAP_PROP_FRAME_WIDTH, 640)
   cap.set(cv2.CAP_PROP_FRAME_HEIGHT, 480)
   ```

---

### ❌ Problem: `/webcam/stream` endpoint shows no video

**Cause**: Streaming not properly configured

**Solutions**:

1. **Test with curl**:

   ```bash
   curl -v http://localhost:5000/webcam/stream

   # Should show streaming data continuously
   ```

2. **Check browser support**:
   - Chrome/Firefox: Should work
   - Safari: May require special headers
   - IE: Not supported

3. **Verify endpoint exists**:
   ```bash
   curl http://localhost:5000/api/status | grep stream
   ```

---

## Detection Accuracy Issues

### ❌ Problem: Detection always returns same result regardless of image

**Cause**: Dataset too similar or threshold incorrectly set

**Solutions**:

1. **Verify dataset diversity**:
   - Ensure genuine and fake photos are clearly different
   - Include various angles, lighting conditions, denominations
   - Minimum 10 images per category recommended

2. **Check dataset files**:

   ```bash
   ls -la python-flask-api/dataset/asli/
   ls -la python-flask-api/dataset/palsu/

   # Should see multiple .jpg files
   ```

3. **Adjust confidence threshold**:
   - Current default: 0.5 (50%)
   - Modify in app.py:

   ```python
   CONFIDENCE_THRESHOLD = 0.6  # Increase for stricter detection
   ```

4. **Test with known images**:
   ```bash
   # Use test images from dataset
   curl -X POST http://localhost:5000/api/detect-fake-money \
        -H "Content-Type: application/json" \
        -d '{"image_path": "dataset/asli/asli_001.jpg"}'
   ```

---

### ❌ Problem: Too many false positives (genuine marked as fake)

**Cause**: Confidence threshold too high or bad dataset

**Solutions**:

1. **Lower confidence threshold**:

   ```python
   # In app.py FakeMoneyDetector class
   if genuine_score > 0.6:  # Changed from 0.7
       return 'genuine'
   ```

2. **Improve dataset**:
   - Remove blurry images
   - Ensure consistent lighting
   - Include more diverse samples

3. **Check feature matching algorithm**:
   ```python
   # Try different parameters
   detector = cv2.ORB_create(nfeatures=1000)  # Increase from 500
   ```

---

### ❌ Problem: Detection accuracy is still low

**Cause**: Poor dataset quality

**Solutions**:

1. **Improve dataset**:

   ```
   ✅ DO:
   - Clear, well-lit photos
   - Straight-on angles
   - Consistent background
   - Real money samples
   - 15-20+ images per category

   ❌ DON'T:
   - Blurry images
   - Extreme angles
   - Shadows or reflection
   - Different image sizes
   - Too few samples
   ```

2. **Preprocess images**:
   - Resize to consistent dimensions (800x600)
   - Normalize brightness/contrast
   - Remove background noise

3. **Try different algorithm**:
   ```python
   # Try SIFT instead of ORB (slower but more accurate)
   sift = cv2.SIFT_create()
   ```

---

## Performance Issues

### ❌ Problem: Detection takes >2 seconds

**Cause**: Large dataset or slow hardware

**Solutions**:

1. **Check system specs**:

   ```bash
   # Check CPU/Memory usage
   # Linux: top
   # Windows: Task Manager
   # macOS: Activity Monitor
   ```

2. **Reduce dataset size** (testing):
   - Keep only 5 best images per category
   - Later increase as performance improves

3. **Optimize image processing**:

   ```python
   # Resize images for faster processing
   frame = cv2.resize(frame, (320, 240))  # Smaller = faster
   ```

4. **Use GPU acceleration**:
   ```bash
   # Install CUDA support (NVIDIA)
   pip install opencv-python-headless[cuda]
   ```

---

### ❌ Problem: Memory usage grows over time

**Cause**: Memory leak or not releasing resources

**Solutions**:

1. **Ensure proper cleanup**:

   ```python
   # In WebcamCapture class
   def cleanup(self):
       if self.capture is not None:
           self.capture.release()
   ```

2. **Monitor memory**:

   ```bash
   # Linux
   watch -n 1 'ps aux | grep python'
   ```

3. **Restart API periodically** (in production):
   - Use systemd with restart on failure
   - Monitor via Docker health checks

---

## Integration Issues

### ❌ Problem: Laravel cannot connect to Flask API

**Error**: `Connection refused` or `TimeoutException`

**Solutions**:

1. **Verify Flask API is running**:

   ```bash
   curl http://localhost:5000/health

   # Should return: {"status": "ok"}
   ```

2. **Check firewall**:

   ```bash
   # Linux: Check if port 5000 is open
   sudo ufw allow 5000

   # Windows: Allow through Windows Defender
   ```

3. **Check URL in Laravel**:

   ```php
   // In .env
   FLASK_API_URL=http://localhost:5000

   // In controller
   $response = Http::get(config('services.flask.url') . '/health');
   ```

4. **Debug connection**:
   ```bash
   # Test from Laravel server
   php -r "var_dump(file_get_contents('http://localhost:5000/health'));"
   ```

---

### ❌ Problem: Base64 image encoding/decoding fails

**Error**: `Invalid image data` or `Corrupted data`

**Solutions**:

1. **Verify encoding in PHP**:

   ```php
   $image = file_get_contents($filepath);
   $base64 = base64_encode($image);

   // Verify it's valid
   $decoded = base64_decode($base64);
   if ($decoded === false) {
       throw new Exception('Invalid base64');
   }
   ```

2. **Verify decoding in Python**:

   ```python
   import base64
   try:
       frame_data = base64.b64decode(frame_base64)
       # Should not raise exception
   except Exception as e:
       print(f"Invalid base64: {e}")
   ```

3. **Handle binary data properly**:
   ```php
   // Ensure binary data is properly formatted
   $data = json_encode(['frame_base64' => $base64], JSON_UNESCAPED_SLASHES);
   ```

---

## FAQ & Common Questions

### Q1: What image formats are supported?

**A**: JPG, PNG, BMP, TIFF

- Recommended: JPG (best balance of size/quality)
- Avoid: WebP, GIF (not supported)

---

### Q2: What's the maximum file size for detection?

**A**: No hard limit, but recommended < 5MB

- Larger files = slower processing
- Resize large images first

---

### Q3: How do I improve detection accuracy?

**A**: Three approaches:

1. **Better dataset** (most important)
   - More diverse images
   - Better lighting and angles
   - Real-world samples

2. **Tune parameters**
   - Adjust confidence threshold
   - Increase ORB features
   - Try different algorithms

3. **Preprocessing**
   - Normalize brightness
   - Remove noise
   - Resize consistently

---

### Q4: Can I use the API on mobile?

**A**: Yes, with CORS enabled

- Make HTTP POST requests to /scan-money
- Send base64-encoded image
- Handle CORS headers properly

---

### Q5: Is the API secure for production?

**A**: Current version for development/testing only

**For production, add**:

- API authentication (API keys or JWT)
- Rate limiting (per IP/endpoint)
- HTTPS/TLS encryption
- Input validation
- Request logging
- Error handling
- Monitoring

Example production middleware:

```python
@app.before_request
def before_request():
    # Check API key
    api_key = request.headers.get('X-API-Key')
    if not api_key or api_key != os.getenv('API_KEY'):
        return jsonify({'error': 'Unauthorized'}), 401
```

---

### Q6: How do I deploy to production?

**A**: Use production WSGI server

```bash
# Install Gunicorn
pip install gunicorn

# Run with Gunicorn
gunicorn -w 4 -b 0.0.0.0:5000 app:app

# Or with uWSGI
pip install uwsgi
uwsgi --http :5000 --wsgi-file app.py --callable app --processes 4
```

---

### Q7: Can I use this offline?

**A**: Yes

- No internet required
- API runs locally
- Dataset stored locally
- No external API calls

---

### Q8: What happens if no templates are loaded?

**A**: API returns error:

```json
{
  "error": "Detector not ready",
  "message": "No templates loaded. Add images to dataset/"
}
```

**Fix**: Add images to dataset/asli/ and dataset/palsu/

---

### Q9: How do I test the API without a webcam?

**A**: Use test images:

```bash
python quick_start.py

# Or manually:
curl -X POST http://localhost:5000/api/detect-fake-money \
     -H "Content-Type: application/json" \
     -d '{"image_path": "dataset/asli/sample.jpg"}'
```

---

### Q10: How often should I update the dataset?

**A**: Recommended:

- Monthly: Review detection logs for misclassifications
- Quarterly: Add new money denominations/types
- Yearly: Complete dataset overhaul with new samples

---

## Getting Help

If you still have issues:

1. **Check logs**:

   ```bash
   # Enable debug logging
   export FLASK_DEBUG=1
   python app.py
   ```

2. **Review code comments**:
   - app.py has detailed comments
   - Check README_FAKE_MONEY.md for examples

3. **Test step-by-step**:

   ```bash
   # Test each endpoint individually
   curl http://localhost:5000/health
   curl http://localhost:5000/api/status
   # etc.
   ```

4. **Check system compatibility**:
   - Python 3.7+
   - OpenCV 4.8.0+
   - Flask 2.3+

---

**Last Updated**: 2024
**Version**: 1.0
**Status**: Production Ready (with security hardening)
