<?php

namespace App\Controllers;

class Contact extends BaseController
{
    public function index(): string
    {
        $data = [
            '_view' => 'pages/contact',
            'active_page' => 'contact'
        ];
        
        return view('layouts/main',$data);
    }

    public function send()
    {
        // Enable error reporting for debugging
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
    
        // Check if it's POST request
        if (!$this->request->getMethod() === 'post') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid request method'
            ]);
        }
    
        try {
            // Simple validation
            $validation = \Config\Services::validation();
            $validation->setRules([
                'name' => 'required|min_length[2]',
                'email' => 'required|valid_email',
                'subject' => 'required',
                'message' => 'required'
            ]);
    
            if (!$validation->withRequest($this->request)->run()) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Validation failed',
                    'errors' => $validation->getErrors()
                ]);
            }
    
            // Get and sanitize form data
            $data = [
                'name' => $this->sanitizeInput($this->request->getPost('name'), 'string'),
                'email' => $this->sanitizeInput($this->request->getPost('email'), 'email'),
                'subject' => $this->sanitizeInput($this->request->getPost('subject'), 'string'),
                'message' => $this->sanitizeMessage($this->request->getPost('message')) // Special handling for message
            ];
    
            // Try to send email
            $emailSent = $this->sendEmail($data);
    
            if ($emailSent) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Thank you! Your message has been sent successfully.'
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Message received but email could not be sent. We will contact you soon.'
                ]);
            }
    
        } catch (\Exception $e) {
            log_message('error', 'Contact form error: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Sanitize regular input fields
     */
    private function sanitizeInput($input, $type = 'string')
    {
        if (empty($input)) {
            return '';
        }
    
        $input = trim($input);
        
        switch ($type) {
            case 'email':
                return filter_var($input, FILTER_SANITIZE_EMAIL);
                
            case 'string':
            default:
                // Remove potentially harmful characters but keep basic text
                $input = strip_tags($input); // Remove all HTML tags
                $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
                return $input;
        }
    }
    
    /**
     * Sanitize message field - allows line breaks and basic HTML formatting
     */
    private function sanitizeMessage($message)
    {
        if (empty($message)) {
            return '';
        }
    
        $message = trim($message);
        
        // Define allowed HTML tags for formatting
        $allowedTags = '<br><strong><b><em><i><u><span><p><div><ul><ol><li>';
        
        // Strip all tags except allowed ones
        $message = strip_tags($message, $allowedTags);
        
        // Convert newlines to <br> tags for proper formatting
        $message = nl2br($message);
        
        // Additional security: remove any attributes from allowed tags
        $message = preg_replace('/<([a-z][a-z0-9]*)[^>]*?(\/?)>/i', '<$1$2>', $message);
        
        // Escape any remaining special characters
        $message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        
        // Decode the allowed tags back to HTML
        $message = htmlspecialchars_decode($message, ENT_QUOTES);
        
        return $message;
    }
    
    /**
     * Alternative sanitizeMessage method - if you prefer to allow only line breaks without HTML
     */
    private function sanitizeMessageBasic($message)
    {
        if (empty($message)) {
            return '';
        }
    
        $message = trim($message);
        
        // Remove all HTML tags completely
        $message = strip_tags($message);
        
        // Escape special characters
        $message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        
        // Convert newlines to <br> tags for email formatting
        $message = nl2br($message);
        
        return $message;
    }

    private function sendEmail($data)
    {
        try {
            $email = \Config\Services::email();

            // Use mail() function as fallback (most reliable)
            $email->setMailType('html');
            $email->setFrom($data['email'], $data['name']);
            $email->setTo('info@brightonholdings.com.fj');
            $email->setSubject('Brighton Contact: ' . $data['subject']);
            $email->setMessage($this->simpleEmailTemplate($data));

            return $email->send();
            
        } catch (\Exception $e) {
            log_message('error', 'Email error: ' . $e->getMessage());
            return false;
        }
    }

    private function simpleEmailTemplate($data)
    {
        
        /*return '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Contact Form Submission</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    line-height: 1.6;
                    color: #333;
                    margin: 0;
                    padding: 0;
                    background-color: #f4f4f4;
                }
                .email-container {
                    max-width: 600px;
                    margin: 0 auto;
                    background-color: #ffffff;
                    border-radius: 10px;
                    overflow: hidden;
                    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                }
                .email-header {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    padding: 30px 20px;
                    text-align: center;
                }
                .email-header h1 {
                    margin: 0;
                    font-size: 28px;
                    font-weight: bold;
                }
                .email-body {
                    padding: 30px;
                }
                .message-box {
                    background-color: #f8f9fa;
                    border-left: 4px solid #667eea;
                    padding: 20px;
                    margin: 20px 0;
                    border-radius: 0 8px 8px 0;
                }
                .info-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 15px;
                    margin-bottom: 20px;
                }
                .info-item {
                    background-color: #f8f9fa;
                    padding: 15px;
                    border-radius: 8px;
                    border: 1px solid #e9ecef;
                }
                .info-label {
                    font-weight: bold;
                    color: #495057;
                    font-size: 14px;
                    margin-bottom: 5px;
                }
                .info-value {
                    color: #212529;
                    font-size: 16px;
                }
                .email-footer {
                    background-color: #f8f9fa;
                    padding: 20px;
                    text-align: center;
                    border-top: 1px solid #dee2e6;
                    color: #6c757d;
                    font-size: 14px;
                }
                .timestamp {
                    background-color: #e9ecef;
                    padding: 10px;
                    border-radius: 5px;
                    text-align: center;
                    margin-top: 20px;
                    font-size: 12px;
                    color: #6c757d;
                }
                @media (max-width: 600px) {
                    .info-grid {
                        grid-template-columns: 1fr;
                    }
                    .email-body {
                        padding: 20px;
                    }
                }
            </style>
        </head>
        <body>
            <div class="email-container">
                <div class="email-header">
                    <h1>📧 New Contact Message</h1>
                    <p>You have received a new message from your website contact form</p>
                </div>
                
                <div class="email-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">From</div>
                            <div class="info-value">' . htmlspecialchars($data['name']) . '</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Email</div>
                            <div class="info-value">' . htmlspecialchars($data['email']) . '</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Subject</div>
                            <div class="info-value">' . htmlspecialchars($data['subject']) . '</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Date & Time</div>
                            <div class="info-value">' . date('F j, Y \a\t g:i A', strtotime($data['timestamp'])) . '</div>
                        </div>
                    </div>
                    
                    <div class="message-box">
                        <div style="font-weight: bold; margin-bottom: 10px; color: #495057;">Message:</div>
                        <div style="white-space: pre-line; color: #212529;">' . htmlspecialchars($data['message']) . '</div>
                    </div>
                    
                    <div class="timestamp">
                        IP Address: ' . $data['ip_address'] . ' | Sent via Website Contact Form
                    </div>
                </div>
                
                <div class="email-footer">
                    <p>&copy; ' . date('Y') . ' Brighton Holdings. All rights reserved.</p>
                    <p>This email was automatically generated from your website contact form.</p>
                </div>
            </div>
        </body>
        </html>
        ';*/
        
        return "
        <html>
        <body style='font-family: Arial, sans-serif;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd;'>
                <h2 style='color: #333;'>New Contact Form Submission</h2>
                
                <table style='width: 100%; border-collapse: collapse;'>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #ddd; background: #f9f9f9;'><strong>Name:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$data['name']}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #ddd; background: #f9f9f9;'><strong>Email:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$data['email']}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #ddd; background: #f9f9f9;'><strong>Subject:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$data['subject']}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #ddd; background: #f9f9f9;'><strong>Message:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$data['message']}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #ddd; background: #f9f9f9;'><strong>Date:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>" . date('Y-m-d H:i:s') . "</td>
                    </tr>
                </table>
                
                <div style='margin-top: 20px; padding: 10px; background: #f5f5f5; font-size: 12px;'>
                    This email was sent from the contact form on your website.
                </div>
            </div>
        </body>
        </html>
        ";
    }
}