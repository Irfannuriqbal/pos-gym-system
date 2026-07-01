# Fake Money Detection API

This is a Python Flask API for detecting fake money using OpenCV.

## Installation

```bash
pip install -r requirements.txt
```

## Usage

Start the server:

```bash
python app.py
```

The server will run on `http://localhost:5000`

## API Endpoints

### Detect Fake Money

**Endpoint:** `POST /api/detect-fake-money`

**Request:**

```json
{
  "image_path": "/path/to/image.jpg"
}
```

**Response:**

```json
{
    "success": true,
    "result": "genuine" | "fake" | "uncertain",
    "confidence": 0.85,
    "is_fake": false,
    "details": {
        "genuine_score": 45.23,
        "fake_score": 12.45
    }
}
```

### Status

**Endpoint:** `GET /api/status`

**Response:**

```json
{
  "status": "running",
  "detector": {
    "genuine_templates": 5,
    "fake_templates": 3,
    "ready": true
  }
}
```

### Health Check

**Endpoint:** `GET /health`

**Response:**

```json
{
  "status": "ok"
}
```

## Dataset Structure

Place reference money images in:

- `dataset/asli/` - Genuine money images
- `dataset/palsu/` - Fake money images

Supported formats: JPG, PNG

## Algorithm

The detection uses:

1. **Feature Matching (ORB)** - Extracts and matches feature points
2. **Template Matching** - Compares image templates
3. **Scoring** - Calculates confidence based on matching results

## Performance

- Fast processing (< 1 second per image)
- Works with typical webcam resolution
- Can be trained with custom datasets
