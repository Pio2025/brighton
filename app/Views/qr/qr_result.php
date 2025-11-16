<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your QR Code</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .result-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 40px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .qr-code-image {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 20px;
            background: white;
        }
        .btn-download {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            color: white;
        }
        .btn-new {
            background: linear-gradient(135deg, #6c757d, #495057);
            border: none;
            color: white;
        }
        .social-share {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }
        .social-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: transform 0.3s ease;
        }
        .social-btn:hover {
            transform: translateY(-3px);
            color: white;
        }
        .facebook { background: #3b5998; }
        .twitter { background: #1da1f2; }
        .linkedin { background: #0077b5; }
        .whatsapp { background: #25d366; }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <div class="result-container text-center">
            <h2 class="mb-4">Your QR Code is Ready!</h2>
            
            <div class="mb-4">
                <p class="text-muted">URL: <a href="<?= $original_url ?>" target="_blank"><?= $original_url ?></a></p>
            </div>

            <div class="qr-code-image mb-4 mx-auto" style="max-width: 300px;">
                <img src="<?= $qr_code ?>" alt="QR Code" class="img-fluid">
            </div>

            <!-- Social Media Sharing -->
            <div class="social-share">
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($page_url) ?>" 
                   class="social-btn facebook" target="_blank">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?url=<?= urlencode($page_url) ?>&text=Check out this QR code!" 
                   class="social-btn twitter" target="_blank">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($page_url) ?>" 
                   class="social-btn linkedin" target="_blank">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="https://wa.me/?text=Check out this QR code: <?= urlencode($page_url) ?>" 
                   class="social-btn whatsapp" target="_blank">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="<?= base_url('qr-generator/download?url=' . urlencode($original_url)) ?>" 
                   class="btn btn-download btn-lg">
                    <i class="fas fa-download me-2"></i>Download QR Code
                </a>
                
                <a href="<?= base_url('qr-generator') ?>" class="btn btn-new btn-lg">
                    <i class="fas fa-plus me-2"></i>Generate New QR
                </a>
            </div>

            <div class="mt-4">
                <p class="text-muted">Right-click on the QR code and select "Save image as..." to save it manually.</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>