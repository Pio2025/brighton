<?php

namespace App\Controllers;

class QrGenerator extends BaseController
{
    public function index()
    {
        return view('qr_form');
    }

    public function generate()
    {
        // Validate input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'url' => 'required|valid_url'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', 'Please enter a valid URL');
        }

        $url = $this->request->getPost('url');
        
        // Generate QR code
        $qrCode = $this->generateQRCode($url);
        
        if (!$qrCode) {
            return redirect()->back()->with('error', 'Failed to generate QR code');
        }

        $data = [
            'qr_code' => $qrCode,
            'original_url' => $url,
            'page_url' => current_url()
        ];

        return view('qr_result', $data);
    }

    private function generateQRCode($url)
    {
        try {
            // Using Google Charts API for QR code generation
            $size = 300;
            $qrUrl = "https://chart.googleapis.com/chart?cht=qr&chs={$size}x{$size}&chl=" . urlencode($url);
            
            // Get QR code image content
            $imageContent = file_get_contents($qrUrl);
            
            if ($imageContent) {
                return 'data:image/png;base64,' . base64_encode($imageContent);
            }
            
            return false;
        } catch (\Exception $e) {
            log_message('error', 'QR Code Generation Error: ' . $e->getMessage());
            return false;
        }
    }

    public function download()
    {
        $url = $this->request->getGet('url');
        
        if (!$url) {
            return $this->response->setStatusCode(400)->setBody('URL parameter is required');
        }

        $qrCode = $this->generateQRCode($url);
        
        if (!$qrCode) {
            return $this->response->setStatusCode(500)->setBody('Failed to generate QR code');
        }

        // Remove data URL prefix and decode
        $base64 = str_replace('data:image/png;base64,', '', $qrCode);
        $imageData = base64_decode($base64);

        // Set headers for download
        return $this->response
            ->setHeader('Content-Type', 'image/png')
            ->setHeader('Content-Disposition', 'attachment; filename="qrcode.png"')
            ->setHeader('Content-Length', strlen($imageData))
            ->setBody($imageData);
    }
}