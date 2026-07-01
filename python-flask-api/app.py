from flask import Flask, request, jsonify, render_template_string
from flask_cors import CORS
import cv2
import numpy as np
import os
from pathlib import Path
import json
from datetime import datetime
import base64

app = Flask(__name__)
CORS(app)

# Configuration
BASE_DIR = Path(__file__).parent
DATASET_DIR = BASE_DIR / "dataset"
GENUINE_DIR = DATASET_DIR / "asli"
FAKE_DIR = DATASET_DIR / "palsu"

# Create dataset directories if they don't exist
GENUINE_DIR.mkdir(parents=True, exist_ok=True)
FAKE_DIR.mkdir(parents=True, exist_ok=True)


class FakeMoneyDetector:
    """
    Detects fake money using OpenCV template matching and feature comparison
    """

    def __init__(self):
        self.genuine_templates = self._load_templates(GENUINE_DIR)
        self.fake_templates = self._load_templates(FAKE_DIR)

    def _load_templates(self, directory):
        """Load all images from directory"""
        templates = []
        if directory.exists():
            for img_file in directory.glob('*.jpg'):
                try:
                    img = cv2.imread(str(img_file), cv2.IMREAD_GRAYSCALE)
                    if img is not None:
                        templates.append(img)
                except Exception as e:
                    print(f"Error loading {img_file}: {e}")
        return templates

    def extract_features(self, image):
        """Extract features from image using ORB"""
        orb = cv2.ORB_create(nfeatures=500)
        keypoints, descriptors = orb.detectAndCompute(image, None)
        return keypoints, descriptors

    def match_features(self, descriptors1, descriptors2):
        """Match features between two images"""
        if descriptors1 is None or descriptors2 is None:
            return 0

        bf = cv2.BFMatcher(cv2.NORM_HAMMING, crossCheck=True)
        try:
            matches = bf.match(descriptors1, descriptors2)
            matches = sorted(matches, key=lambda x: x.distance)
            return len(matches)
        except Exception as e:
            print(f"Error matching features: {e}")
            return 0

    def template_match(self, image, template):
        """Match template in image"""
        if template.shape[0] > image.shape[0] or template.shape[1] > image.shape[1]:
            return 0

        try:
            result = cv2.matchTemplate(image, template, cv2.TM_CCOEFF_NORMED)
            min_val, max_val, min_loc, max_loc = cv2.minMaxLoc(result)
            return max_val
        except Exception as e:
            print(f"Error in template matching: {e}")
            return 0

    def detect(self, image_path):
        """
        Detect if money is fake or genuine
        Returns: {
            'result': 'genuine' | 'fake' | 'uncertain',
            'confidence': float (0-1),
            'is_fake': bool,
            'details': dict with matching scores
        }
        """

        # Read image
        img = cv2.imread(image_path)
        if img is None:
            return {
                'result': 'uncertain',
                'confidence': 0,
                'is_fake': False,
                'error': 'Could not read image'
            }

        gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)

        # Extract features
        keypoints, descriptors = self.extract_features(gray)

        if descriptors is None:
            return {
                'result': 'uncertain',
                'confidence': 0,
                'is_fake': False,
                'error': 'Could not extract features'
            }

        # Match against genuine templates
        genuine_feature_scores = []
        genuine_template_scores = []
        for template in self.genuine_templates:
            _, template_desc = self.extract_features(template)
            if template_desc is not None:
                matches = self.match_features(descriptors, template_desc)
                genuine_feature_scores.append(min(matches, 100))

            score = self.template_match(gray, template)
            genuine_template_scores.append(score * 100)

        # Match against fake templates
        fake_feature_scores = []
        fake_template_scores = []
        for template in self.fake_templates:
            _, template_desc = self.extract_features(template)
            if template_desc is not None:
                matches = self.match_features(descriptors, template_desc)
                fake_feature_scores.append(min(matches, 100))

            score = self.template_match(gray, template)
            fake_template_scores.append(score * 100)

        # Calculate normalized scores
        genuine_feature_score = np.mean(genuine_feature_scores) if genuine_feature_scores else 0
        genuine_template_score = np.mean(genuine_template_scores) if genuine_template_scores else 0
        fake_feature_score = np.mean(fake_feature_scores) if fake_feature_scores else 0
        fake_template_score = np.mean(fake_template_scores) if fake_template_scores else 0

        genuine_score = (genuine_feature_score * 0.4) + (genuine_template_score * 0.6)
        fake_score = (fake_feature_score * 0.4) + (fake_template_score * 0.6)

        # Use absolute thresholds for classification
        genuine_threshold = 60.0
        fake_threshold = 70.0  # Higher threshold for fake since dataset is smaller

        if genuine_score >= genuine_threshold and genuine_score > fake_score:
            result = 'genuine'
            is_fake = False
            confidence = genuine_score / 100.0
        elif fake_score >= fake_threshold and fake_score > genuine_score:
            result = 'fake'
            is_fake = True
            confidence = fake_score / 100.0
        else:
            result = 'uncertain'
            is_fake = False
            confidence = max(genuine_score, fake_score) / 100.0

        confidence = min(max(confidence, 0), 1)

        return {
            'result': result,
            'confidence': round(confidence, 4),
            'is_fake': is_fake,
            'details': {
                'genuine_score': round(genuine_score, 2),
                'fake_score': round(fake_score, 2),
                'genuine_templates_count': len(self.genuine_templates),
                'fake_templates_count': len(self.fake_templates),
            }
        }


# Initialize detector
detector = FakeMoneyDetector()


@app.route('/scan-money', methods=['POST'])
def scan_money():
    """
    🔍 Scan money from webcam or image
    POST /scan-money
    
    Request body (JSON):
    {
        "image_base64": "optional base64 encoded image"
    }
    
    If no image_base64 provided, will capture from webcam
    
    Response:
    {
        "status": "Kemungkinan Asli" | "Terindikasi Palsu",
        "confidence": 0.0-1.0,
        "details": {...},
        "timestamp": "ISO datetime"
    }
    """
    try:
        data = request.get_json() if request.is_json else {}
        image_base64 = data.get('image_base64')
        
        img = None
        
        # If image provided as base64
        if image_base64:
            try:
                img_data = base64.b64decode(image_base64)
                nparr = np.frombuffer(img_data, np.uint8)
                img = cv2.imdecode(nparr, cv2.IMREAD_COLOR)
            except Exception as e:
                return jsonify({
                    'status': 'Error',
                    'message': f'Invalid base64 image: {str(e)}'
                }), 400
        else:
            # Capture from webcam
            cap = cv2.VideoCapture(0)
            if not cap.isOpened():
                return jsonify({
                    'status': 'Error',
                    'message': 'Webcam not available'
                }), 400
            
            # Capture single frame
            ret, img = cap.read()
            cap.release()
            
            if not ret or img is None:
                return jsonify({
                    'status': 'Error',
                    'message': 'Failed to capture from webcam'
                }), 400
        
        if img is None:
            return jsonify({
                'status': 'Error',
                'message': 'No valid image provided'
            }), 400
        
        # Save temp image for detection
        temp_path = BASE_DIR / 'temp_scan.jpg'
        cv2.imwrite(str(temp_path), img)
        
        # Perform detection
        result = detector.detect(str(temp_path))
        
        # Clean up temp file
        try:
            os.remove(temp_path)
        except:
            pass
        
        # Determine status (Indonesian labels)
        if result['is_fake']:
            status = 'Terindikasi Palsu'
        else:
            status = 'Kemungkinan Asli'
        
        return jsonify({
            'status': status,
            'confidence': result.get('confidence', 0),
            'details': result.get('details', {}),
            'timestamp': datetime.now().isoformat()
        })
    
    except Exception as e:
        return jsonify({
            'status': 'Error',
            'message': str(e)
        }), 500


@app.route('/webcam-stream', methods=['GET'])
def webcam_stream():
    """
    🎥 HTML page for real-time webcam streaming and scanning
    """
    html_template = '''
    <!DOCTYPE html>
    <html>
    <head>
        <title>🎥 Fake Money Detection - Webcam Scanner</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }
            .container {
                background: white;
                border-radius: 15px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                padding: 30px;
                max-width: 800px;
                width: 100%;
            }
            h1 {
                color: #333;
                margin-bottom: 20px;
                text-align: center;
                font-size: 28px;
            }
            .camera-section {
                background: #f5f5f5;
                border-radius: 10px;
                padding: 20px;
                margin-bottom: 20px;
            }
            #video {
                width: 100%;
                border-radius: 8px;
                background: #000;
                display: none;
            }
            #canvas {
                display: none;
            }
            .button-group {
                display: flex;
                gap: 10px;
                margin-top: 15px;
                flex-wrap: wrap;
            }
            button {
                flex: 1;
                padding: 12px 20px;
                border: none;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                min-width: 150px;
            }
            .btn-primary {
                background: #667eea;
                color: white;
            }
            .btn-primary:hover {
                background: #5568d3;
                transform: translateY(-2px);
            }
            .btn-danger {
                background: #f56565;
                color: white;
            }
            .btn-danger:hover {
                background: #e53e3e;
            }
            .btn-success {
                background: #48bb78;
                color: white;
            }
            .btn-success:hover {
                background: #38a169;
            }
            .result-section {
                background: #f5f5f5;
                border-radius: 10px;
                padding: 20px;
                margin-top: 20px;
                display: none;
            }
            .result-status {
                font-size: 24px;
                font-weight: bold;
                margin-bottom: 15px;
                padding: 15px;
                border-radius: 8px;
            }
            .status-fake {
                background: #fed7d7;
                color: #c53030;
            }
            .status-genuine {
                background: #c6f6d5;
                color: #22543d;
            }
            .status-error {
                background: #fef5e7;
                color: #7d6608;
            }
            .result-details {
                background: white;
                padding: 15px;
                border-radius: 8px;
                font-size: 14px;
            }
            .detail-row {
                display: flex;
                justify-content: space-between;
                padding: 8px 0;
                border-bottom: 1px solid #e0e0e0;
            }
            .detail-row:last-child {
                border-bottom: none;
            }
            .detail-label {
                font-weight: 600;
                color: #555;
            }
            .detail-value {
                color: #667eea;
                font-weight: 500;
            }
            .loader {
                display: none;
                text-align: center;
                padding: 20px;
            }
            .spinner {
                border: 4px solid #f3f3f3;
                border-top: 4px solid #667eea;
                border-radius: 50%;
                width: 40px;
                height: 40px;
                animation: spin 1s linear infinite;
                margin: 0 auto 10px;
            }
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            .info-box {
                background: #e6f3ff;
                border-left: 4px solid #667eea;
                padding: 12px;
                border-radius: 4px;
                margin-bottom: 15px;
                font-size: 14px;
                color: #2d3748;
            }
            .timestamp {
                color: #999;
                font-size: 12px;
                margin-top: 10px;
                text-align: right;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>🔍 Fake Money Detection System</h1>
            
            <div class="info-box">
                ℹ️ Arahkan uang ke kamera, kemudian klik "Scan" untuk mendeteksi keaslian.
            </div>
            
            <div class="camera-section">
                <video id="video" playsinline autoplay></video>
                <canvas id="canvas"></canvas>
                <div class="button-group">
                    <button class="btn-primary" onclick="startCamera()">📷 Mulai Kamera</button>
                    <button class="btn-danger" onclick="stopCamera()">⏹️ Hentikan</button>
                    <button class="btn-success" onclick="scanMoney()">🔍 Scan Uang</button>
                </div>
            </div>
            
            <div class="loader" id="loader">
                <div class="spinner"></div>
                <p>Processing...</p>
            </div>
            
            <div class="result-section" id="result-section">
                <div class="result-status" id="result-status"></div>
                <div class="result-details">
                    <div class="detail-row">
                        <span class="detail-label">Confidence Score:</span>
                        <span class="detail-value" id="confidence">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Genuine Score:</span>
                        <span class="detail-value" id="genuine-score">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Fake Score:</span>
                        <span class="detail-value" id="fake-score">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Templates Available:</span>
                        <span class="detail-value" id="templates">-</span>
                    </div>
                    <div class="timestamp" id="timestamp">-</div>
                </div>
            </div>
        </div>
        
        <script>
            let stream = null;
            let videoElement = document.getElementById('video');
            let canvasElement = document.getElementById('canvas');
            let ctx = canvasElement.getContext('2d');
            
            async function startCamera() {
                try {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: 'environment' },
                        audio: false
                    });
                    videoElement.srcObject = stream;
                    videoElement.style.display = 'block';
                } catch (error) {
                    alert('Error accessing camera: ' + error.message);
                }
            }
            
            function stopCamera() {
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                    videoElement.style.display = 'none';
                }
            }
            
            async function scanMoney() {
                if (!videoElement.srcObject) {
                    alert('Please start camera first');
                    return;
                }
                
                canvasElement.width = videoElement.videoWidth;
                canvasElement.height = videoElement.videoHeight;
                ctx.drawImage(videoElement, 0, 0);
                
                const imageBase64 = canvasElement.toDataURL('image/jpeg').split(',')[1];
                
                document.getElementById('loader').style.display = 'block';
                document.getElementById('result-section').style.display = 'none';
                
                try {
                    const response = await fetch('/scan-money', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            image_base64: imageBase64
                        })
                    });
                    
                    const data = await response.json();
                    showResult(data);
                } catch (error) {
                    alert('Error: ' + error.message);
                } finally {
                    document.getElementById('loader').style.display = 'none';
                }
            }
            
            function showResult(data) {
                const resultStatus = document.getElementById('result-status');
                const resultSection = document.getElementById('result-section');
                
                if (data.status.includes('Palsu')) {
                    resultStatus.className = 'result-status status-fake';
                    resultStatus.textContent = '❌ ' + data.status;
                } else if (data.status.includes('Asli')) {
                    resultStatus.className = 'result-status status-genuine';
                    resultStatus.textContent = '✅ ' + data.status;
                } else {
                    resultStatus.className = 'result-status status-error';
                    resultStatus.textContent = '⚠️ ' + data.status;
                }
                
                document.getElementById('confidence').textContent = 
                    ((data.confidence || 0) * 100).toFixed(2) + '%';
                
                if (data.details) {
                    document.getElementById('genuine-score').textContent = 
                        (data.details.genuine_score || 0).toFixed(2);
                    document.getElementById('fake-score').textContent = 
                        (data.details.fake_score || 0).toFixed(2);
                    document.getElementById('templates').textContent = 
                        (data.details.genuine_templates_count || 0) + ' / ' +
                        (data.details.fake_templates_count || 0);
                }
                
                document.getElementById('timestamp').textContent = 
                    'Scanned: ' + new Date(data.timestamp).toLocaleString();
                
                resultSection.style.display = 'block';
            }
        </script>
    </body>
    </html>
    '''
    return render_template_string(html_template)


@app.route('/', methods=['GET'])
def index():
    """Root endpoint - API documentation"""
    return jsonify({
        'message': 'Fake Money Detection API',
        'version': '1.0',
        'endpoints': {
            'webcam': 'GET /webcam-stream - Real-time webcam scanner UI',
            'scan_money': 'POST /scan-money - Detect money (JSON response)',
            'detect_api': 'POST /api/detect-fake-money - Legacy endpoint',
            'status': 'GET /api/status - Detector status',
            'health': 'GET /health - Health check'
        },
        'quick_start': {
            'webcam': 'Visit http://localhost:5000/webcam-stream',
            'api_example': {
                'method': 'POST',
                'url': 'http://localhost:5000/scan-money',
                'headers': {'Content-Type': 'application/json'},
                'body': {'image_base64': '<base64_encoded_image>'},
                'response': {
                    'status': 'Kemungkinan Asli atau Terindikasi Palsu',
                    'confidence': 0.95,
                    'details': {},
                    'timestamp': 'ISO datetime'
                }
            }
        }
    })

@app.route('/api/detect-fake-money', methods=['POST'])
def detect_fake_money():
    """
    API endpoint for fake money detection
    Expected: JSON with 'image_path' key
    """
    try:
        data = request.get_json()
        image_path = data.get('image_path')

        if not image_path:
            return jsonify({
                'success': False,
                'error': 'No image_path provided'
            }), 400

        if not os.path.exists(image_path):
            return jsonify({
                'success': False,
                'error': 'Image file not found'
            }), 404

        # Perform detection
        result = detector.detect(image_path)

        return jsonify({
            'success': True,
            'timestamp': datetime.now().isoformat(),
            **result
        })

    except Exception as e:
        return jsonify({
            'success': False,
            'error': str(e)
        }), 500


@app.route('/api/status', methods=['GET'])
def get_status():
    """Get API status and detector info"""
    return jsonify({
        'status': 'running',
        'detector': {
            'genuine_templates': len(detector.genuine_templates),
            'fake_templates': len(detector.fake_templates),
            'ready': len(detector.genuine_templates) > 0 and len(detector.fake_templates) > 0
        }
    })


@app.route('/health', methods=['GET'])
def health_check():
    """Health check endpoint"""
    return jsonify({'status': 'ok'})


@app.errorhandler(404)
def not_found(error):
    return jsonify({'error': 'Endpoint not found'}), 404


@app.errorhandler(500)
def server_error(error):
    return jsonify({'error': 'Internal server error'}), 500


if __name__ == '__main__':
    print("\n" + "="*70)
    print("🔍 FAKE MONEY DETECTION API - STARTING")
    print("="*70)
    print(f"\n✅ Configuration:")
    print(f"   • Genuine dataset: {GENUINE_DIR}")
    print(f"   • Fake dataset: {FAKE_DIR}")
    print(f"   • Genuine templates loaded: {len(detector.genuine_templates)}")
    print(f"   • Fake templates loaded: {len(detector.fake_templates)}")
    
    if len(detector.genuine_templates) == 0 or len(detector.fake_templates) == 0:
        print(f"\n⚠️  WARNING: Not all datasets loaded!")
        print(f"   Add images to:")
        print(f"   • {GENUINE_DIR}")
        print(f"   • {FAKE_DIR}")
    
    print(f"\n📍 Available Endpoints:")
    print(f"   • Webcam Scanner: http://localhost:5000/webcam-stream")
    print(f"   • API Endpoint: http://localhost:5000/scan-money (POST)")
    print(f"   • Status: http://localhost:5000/api/status")
    print(f"   • Health: http://localhost:5000/health")
    print(f"   • Root: http://localhost:5000/")
    
    print(f"\n🧪 Testing:")
    print(f"   • Run: python test_api.py")
    
    print(f"\n📚 API Usage Example:")
    print(f"   POST /scan-money")
    print(f"   Body: {{'image_base64': '<image_data>'}}")
    print(f"   Response: {{'status': 'Kemungkinan Asli/Terindikasi Palsu', ...}}")
    
    print("\n" + "="*70)
    print("✨ Server is running! Press Ctrl+C to stop.")
    print("="*70 + "\n")
    
    app.run(debug=True, host='0.0.0.0', port=5000)
