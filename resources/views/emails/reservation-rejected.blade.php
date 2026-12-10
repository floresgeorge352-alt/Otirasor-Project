<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Status - Otirasor Beach and Resort</title>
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
                            <span style="display: inline-block; background: #fee2e2; color: #991b1b; padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 800; letter-spacing: 1px; margin-bottom: 15px;">❌ RESERVATION STATUS UPDATE</span>
                            
                            <h2 style="margin: 0 0 12px 0; color: #023e8a; font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 800;">Hello {{ $booking->guest_name }}</h2>
                            
                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                We regret to inform you that your reservation <strong>#{{ $booking->id }}</strong> at <strong>Otirasor Beach and Resort</strong> could not be approved at this time.
                            </p>

                            <!-- 📦 HIGHLIGHTED DASHED REJECTION REASON BOX -->
                            <div style="background-color: #fef2f2; border: 2px dashed #ef4444; border-radius: 16px; padding: 20px; margin: 25px 0;">
                                <div style="font-size: 12px; font-weight: 800; color: #991b1b; letter-spacing: 1px; margin-bottom: 6px;">REASON FOR REJECTION</div>
                                <div style="font-size: 14px; color: #7f1d1d; font-weight: 600; line-height: 1.5;">
                                    {{ $booking->rejection_reason ?: 'Accommodations are unavailable for the selected dates or payment verification failed.' }}
                                </div>
                            </div>

                            <!-- 📋 DETAILS TABLE -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 20px 0; font-size: 13.5px; background: #f8fafc; border-radius: 14px; padding: 18px; border: 1px solid #e2e8f0;">
                                <tr>
                                    <td style="padding: 6px 0; color: #64748b; font-weight: 600;">Booking Reference:</td>
                                    <td style="padding: 6px 0; color: #023e8a; font-weight: 800; text-align: right;">#{{ $booking->id }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; color: #64748b; font-weight: 600;">Check-in / Check-out:</td>
                                    <td style="padding: 6px 0; color: #0f172a; font-weight: 700; text-align: right;">{{ $booking->check_in }} → {{ $booking->check_out }}</td>
                                </tr>
                            </table>

                            <p style="margin: 20px 0 0 0; font-size: 13px; color: #64748b; line-height: 1.5;">
                                If you have any questions or wish to select alternative booking dates, please contact our resort support or visit our website.
                            </p>
                        </td>
                    </tr>

                    <!-- 🏢 FOOTER AREA -->
                    <tr>
                        <td align="center" style="background-color: #f8fafc; padding: 25px; border-top: 1px solid #e2e8f0; text-align: center;">
                            <strong style="color: #023e8a; font-size: 13px; display: block; margin-bottom: 4px;">Otirasor Beach and Resort</strong>
                            <p style="margin: 0; font-size: 11px; color: #94a3b8;">© {{ date('Y') }} Otirasor Beach and Resort. All rights reserved.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>