<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Re-opened - Otirasor Beach and Resort</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f7fc; font-family: 'Poppins', 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1e293b;">

    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f4f7fc; padding: 30px 10px;">
        <tr>
            <td align="center">
                <!-- MAIN EMAIL CONTAINER CARD -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid #e2e8f0;">
                    
                    <!-- 🌊 HEADER CARD WITH SOLID OCEAN BLUE BRANDING -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #023e8a 0%, #0077b6 100%); padding: 35px 25px; text-align: center; color: #ffffff;">
                            <h1 style="margin: 0; font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 800; letter-spacing: 0.5px; color: #ffffff;">Otirasor Beach and Resort</h1>
                            <p style="margin: 6px 0 0 0; font-size: 12px; opacity: 0.9; color: #e0f2fe; letter-spacing: 0.5px;">Relax • Enjoy • Create Memories</p>
                        </td>
                    </tr>

                    <!-- 📄 BODY CONTENT AREA -->
                    <tr>
                        <td style="padding: 35px 30px;">
                            <span style="display: inline-block; background: #e0f2fe; color: #0284c7; padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 800; letter-spacing: 1px; margin-bottom: 15px;">🔄 ACTION REQUIRED</span>
                            
                            <h2 style="margin: 0 0 15px 0; color: #023e8a; font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 800;">Hello {{ $booking->guest_name }}! 👋</h2>
                            
                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                Your payment submission for <strong>Booking #{{ $booking->id }}</strong> has been re-opened by the resort manager for re-verification.
                            </p>

                            <!-- 📦 HIGHLIGHTED DASHED ACTION BOX -->
                            <div style="background-color: #eff6ff; border: 2px dashed #3b82f6; border-radius: 16px; padding: 22px; text-align: center; margin: 25px 0;">
                                <div style="font-size: 12px; font-weight: 800; color: #1d4ed8; letter-spacing: 1px; margin-bottom: 6px;">RESERVATION REFERENCE</div>
                                <div style="font-size: 28px; font-weight: 900; color: #023e8a; font-family: 'Montserrat', sans-serif; letter-spacing: 2px;">#{{ $booking->id }}</div>
                                <p style="margin: 10px 0 0 0; font-size: 13px; color: #3b82f6; font-weight: 600;">Please re-upload a valid GCash payment proof or screenshot.</p>
                            </div>

                            <!-- 🔘 CALL TO ACTION BUTTON -->
                            <div style="text-align: center; margin: 30px 0;">
                                <a href="{{ url('/my-bookings') }}" style="background: linear-gradient(135deg, #0284c7, #023e8a); color: #ffffff; padding: 14px 32px; border-radius: 30px; font-size: 14px; font-weight: 800; text-decoration: none; display: inline-block; font-family: 'Montserrat', sans-serif; box-shadow: 0 6px 20px rgba(2, 132, 199, 0.35);">
                                    🔄 Re-upload Payment Proof ➔
                                </a>
                            </div>

                            <!-- ⚠️ IMPORTANT ALERT CARD -->
                            <div style="background-color: #fff8e6; border-left: 5px solid #f59e0b; padding: 15px 18px; border-radius: 10px; margin-top: 25px;">
                                <strong style="color: #92400e; font-size: 13px; display: block; margin-bottom: 3px;">⚠️ Important Note:</strong>
                                <p style="margin: 0; font-size: 12.5px; color: #b45309; line-height: 1.5;">Please ensure the GCash reference number and receipt image match your booking amount to avoid cancellation.</p>
                            </div>
                        </td>
                    </tr>

                    <!-- 🏢 FOOTER AREA -->
                    <tr>
                        <td align="center" style="background-color: #f8fafc; padding: 25px; border-top: 1px solid #e2e8f0; text-align: center;">
                            <strong style="color: #023e8a; font-size: 13px; display: block; margin-bottom: 4px;">Otirasor Beach and Resort</strong>
                            <p style="margin: 0; font-size: 11px; color: #94a3b8;">© {{ date('Y') }} Otirasor Beach and Resort. All rights reserved.</p>
                            <p style="margin: 4px 0 0 0; font-size: 10.5px; color: #cbd5e1;">This is an automated message. Please do not reply directly to this email.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>