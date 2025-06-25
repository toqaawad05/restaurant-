<?php
// Load environment variables first
require_once __DIR__ . '/../../config/env_loader.php';
require_once __DIR__ . '/lib/phpmailer_autoload.php';

// Now you can use PHPMailer normally
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailService {
    private $smtp_host;
    private $smtp_username;
    private $smtp_password;
    private $smtp_port;
    private $from_email;
    private $from_name;

    public function __construct() {
        // Load from environment variables with fallback
        $this->smtp_host = $_ENV['SMTP_HOST'] ?? getenv('SMTP_HOST') ?? 'smtp.zoho.com';
        $this->smtp_username = $_ENV['SMTP_USERNAME'] ?? getenv('SMTP_USERNAME');
        $this->smtp_password = $_ENV['SMTP_PASSWORD'] ?? getenv('SMTP_PASSWORD');
        $this->smtp_port = $_ENV['SMTP_PORT'] ?? getenv('SMTP_PORT') ?? 587;
        $this->from_email = $_ENV['FROM_EMAIL'] ?? getenv('FROM_EMAIL');
        $this->from_name = $_ENV['FROM_NAME'] ?? getenv('FROM_NAME') ?? 'Restaurant Support';
        
        // Validate required credentials
        if (empty($this->smtp_password) || empty($this->smtp_username)) {
            throw new Exception('SMTP credentials not configured. Please check your .env file.');
        }
        
        if (empty($this->from_email)) {
            throw new Exception('FROM_EMAIL not configured. Please check your .env file.');
        }
    }
    
    public function sendEmail($to_email, $subject, $body, $to_name = '') {
        $mail = new PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = $this->smtp_host;
            $mail->SMTPAuth = true;
            $mail->Username = $this->smtp_username;
            $mail->Password = $this->smtp_password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $this->smtp_port;
            
            // Recipients
            $mail->setFrom($this->from_email, $this->from_name);
            $mail->addAddress($to_email, $to_name);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            
            $mail->send();
            
            return [
                'success' => true,
                'message' => 'Email sent successfully'
            ];
            
        } catch (Exception $e) {
            error_log("Email sending failed: {$mail->ErrorInfo}");
            return [
                'success' => false,
                'message' => "Email could not be sent. Please try again later."
            ];
        }
    }
    
    public function sendPasswordResetEmail($email, $first_name, $token) {
        $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/restaurant/reset-password.php?token=" . $token;
        
        $subject = 'Password Reset Request';
        
        $body = <<<HTML
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
            <h2 style="color: #333;">Password Reset Request</h2>
            <p>Hello {$first_name},</p>
            <p>You have requested to reset your password. Click the button below to proceed:</p>
            <div style="text-align: center; margin: 20px 0;">
                <a href='{$reset_link}' style="background-color: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">Reset Password</a>
            </div>
            <p>Or copy and paste this link in your browser:</p>
            <p style="word-break: break-all; color: #666;">{$reset_link}</p>
            <p><strong>This link will expire in 30 minutes.</strong></p>
            <p>If you did not request this password reset, please ignore this email.</p>
            <hr style="margin: 20px 0; border: none; border-top: 1px solid #eee;">
            <p style="color: #666; font-size: 12px;">
                Thank you,<br>
                Restaurant Team
            </p>
        </div>
        HTML;
        
        return $this->sendEmail($email, $subject, $body, $first_name);
    }
    
    public function sendWelcomeEmail($email, $first_name) {
        $subject = 'Welcome to Our Restaurant!';
        
        $body = <<<HTML
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
            <h2 style="color: #333;">Welcome to Our Restaurant!</h2>
            <p>Hello {$first_name},</p>
            <p>Thank you for joining our restaurant family! We're excited to serve you.</p>
            <p>You can now:</p>
            <ul>
                <li>Browse our delicious menu</li>
                <li>Make reservations online</li>
                <li>Track your orders</li>
                <li>Earn loyalty points</li>
            </ul>
            <div style="text-align: center; margin: 20px 0;">
                <a href="http://{$_SERVER['HTTP_HOST']}/restaurant/" style="background-color: #28a745; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">Start Exploring</a>
            </div>
            <p>If you have any questions, feel free to contact us.</p>
            <hr style="margin: 20px 0; border: none; border-top: 1px solid #eee;">
            <p style="color: #666; font-size: 12px;">
                Best regards,<br>
                Restaurant Team
            </p>
        </div>
        HTML;
        
        return $this->sendEmail($email, $subject, $body, $first_name);
    }
    
    public function sendOrderConfirmationEmail($email, $first_name, $order_id, $order_details) {
        $subject = "Order #$order_id";
        
        $items_html = '';
        $items_subtotal = 0;
        
        foreach ($order_details['items'] as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $items_subtotal += $subtotal;
        
            $item_name = htmlspecialchars($item['name']);
            $item_quantity = (int)$item['quantity'];
            $item_price = "$" . number_format($item['price'], 2);
            $item_subtotal = "$" . number_format($subtotal, 2);
        
            // Handle product image
            $image_html = '';
            if (!empty($item['image_url'])) {
                $image_url = htmlspecialchars($item['image_url']);
                $image_html = "<img src='{$image_url}' alt='{$item_name}' style='width: 50px; height: 50px; object-fit: cover; border-radius: 4px; margin-right: 10px; vertical-align: middle;'>";
            }
            
            $items_html .= <<<HTML
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center;">
                        {$image_html}
                        <span>{$item_name}</span>
                    </div>
                </td>
                <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: center;">{$item_quantity}</td>
                <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right;">{$item_price}</td>
                <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right;">{$item_subtotal}</td>
            </tr>
            HTML;
        }
        
        // Calculate totals properly
        $delivery_fee = isset($order_details['delivery_fee']) ? (float)$order_details['delivery_fee'] : 0;
        $tax_amount = isset($order_details['tax_amount']) ? (float)$order_details['tax_amount'] : 0;
        $discount_amount = isset($order_details['discount_amount']) ? (float)$order_details['discount_amount'] : 0;
        
        // Calculate subtotal before discount (items + delivery + tax)
        $subtotal_before_discount = $items_subtotal + $delivery_fee + $tax_amount;
        
        // Final total should be subtotal minus discount
        $final_total = $subtotal_before_discount - $discount_amount;
        
        // Build discount section HTML
        $discount_html = '';
        if ($discount_amount > 0 && isset($order_details['discount_code']) && !empty($order_details['discount_code'])) {
            $discount_type_text = '';
            if (isset($order_details['discount_type'])) {
                if ($order_details['discount_type'] === 'percentage' && isset($order_details['discount_percentage'])) {
                    $discount_type_text = " ({$order_details['discount_percentage']}% off)";
                } elseif ($order_details['discount_type'] === 'fixed') {
                    $discount_type_text = " (Fixed discount)";
                }
            }
            
            $formatted_discount = number_format($discount_amount, 2);
            $discount_html = <<<HTML
            <tr>
                <td colspan="3" style="padding: 8px; text-align: right; color: #28a745; font-weight: bold;">
                    Discount ({$order_details['discount_code']}){$discount_type_text}:
                </td>
                <td style="padding: 8px; text-align: right; color: #28a745; font-weight: bold;">-\${$formatted_discount}</td>
            </tr>
            HTML;
        }
        
        // Build summary rows
        $summary_rows = '';
        
        // Items subtotal
        $formatted_items_subtotal = number_format($items_subtotal, 2);
        $summary_rows .= <<<HTML
        <tr>
            <td colspan="3" style="padding: 8px; text-align: right;">Items Subtotal:</td>
            <td style="padding: 8px; text-align: right;">\${$formatted_items_subtotal}</td>
        </tr>
        HTML;
        
        // Delivery fee (if applicable)
        if ($delivery_fee > 0) {
            $formatted_delivery_fee = number_format($delivery_fee, 2);
            $summary_rows .= <<<HTML
            <tr>
                <td colspan="3" style="padding: 8px; text-align: right;">Delivery Fee:</td>
                <td style="padding: 8px; text-align: right;">\${$formatted_delivery_fee}</td>
            </tr>
            HTML;
        }
        
        // Tax (if applicable)
        if ($tax_amount > 0) {
            $formatted_tax_amount = number_format($tax_amount, 2);
            $summary_rows .= <<<HTML
            <tr>
                <td colspan="3" style="padding: 8px; text-align: right;">Tax:</td>
                <td style="padding: 8px; text-align: right;">\${$formatted_tax_amount}</td>
            </tr>
            HTML;
        }
        
        // Add discount row
        $summary_rows .= $discount_html;
        
        // Format final total
        $formatted_final_total = number_format($final_total, 2);
        
        // Escape and format data for HTML
        $safe_first_name = htmlspecialchars($first_name);
        $safe_order_id = htmlspecialchars($order_id);
        $safe_order_date = htmlspecialchars($order_details['date'] ?? 'N/A');
        $safe_estimated_delivery = htmlspecialchars($order_details['estimated_delivery'] ?? 'N/A');
        
        $body = <<<HTML
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
            <h2 style="color: #333;">Order Confirmation</h2>
            <p>Hello {$safe_first_name},</p>
            <p>Thank you for your order! Here are your order details:</p>
            
            <div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;">
                <h3 style="margin: 0; color: #333;">Order #{$safe_order_id}</h3>
                <p style="margin: 5px 0; color: #666;">Order Date: {$safe_order_date}</p>
                <p style="margin: 5px 0; color: #666;">Estimated Delivery: {$safe_estimated_delivery}</p>
            </div>
            
            <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
                <thead>
                    <tr style="background-color: #f8f9fa;">
                        <th style="padding: 12px 8px; text-align: left; border-bottom: 2px solid #dee2e6;">Item</th>
                        <th style="padding: 12px 8px; text-align: center; border-bottom: 2px solid #dee2e6;">Qty</th>
                        <th style="padding: 12px 8px; text-align: right; border-bottom: 2px solid #dee2e6;">Price</th>
                        <th style="padding: 12px 8px; text-align: right; border-bottom: 2px solid #dee2e6;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    {$items_html}
                </tbody>
                <tfoot>
                    {$summary_rows}
                    <tr style="background-color: #f8f9fa; border-top: 2px solid #dee2e6;">
                        <td colspan="3" style="padding: 12px 8px; text-align: right; font-weight: bold; font-size: 16px;">Final Total:</td>
                        <td style="padding: 12px 8px; text-align: right; font-weight: bold; font-size: 16px;">\${$formatted_final_total}</td>
                    </tr>
                </tfoot>
            </table>
            
            <p>Your order is being prepared and will be ready soon!</p>
            
            <hr style="margin: 20px 0; border: none; border-top: 1px solid #eee;">
            <p style="color: #666; font-size: 12px;">
                Thank you for choosing us!<br>
                Restaurant Team
            </p>
        </div>
        HTML;
        
        return $this->sendEmail($email, $subject, $body, $first_name);
    }
}

// Function-based approach (alternative to class)
function sendEmail($to_email, $subject, $body, $to_name = '') {
    $emailService = new EmailService();
    return $emailService->sendEmail($to_email, $subject, $body, $to_name);
}

function sendPasswordResetEmail($email, $first_name, $token) {
    $emailService = new EmailService();
    return $emailService->sendPasswordResetEmail($email, $first_name, $token);
}

function sendWelcomeEmail($email, $first_name) {
    $emailService = new EmailService();
    return $emailService->sendWelcomeEmail($email, $first_name);
}

function sendOrderConfirmationEmail($email, $first_name, $order_id, $order_details) {
    $emailService = new EmailService();
    return $emailService->sendOrderConfirmationEmail($email, $first_name, $order_id, $order_details);
}
?>