<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Approved - Otirasor Beach and Resort</title>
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
                            <span style="display: inline-block; background: #dcfce7; color: #15803d; padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 800; letter-spacing: 1px; margin-bottom: 15px;">🎉 RESERVATION CONFIRMED</span>
                            
                            <h2 style="margin: 0 0 12px 0; color: #023e8a; font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 800;">Hello {{ $booking->guest_name }}! 🌴</h2>
                            
                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                We are happy to inform you that your reservation at <strong>Otirasor Beach and Resort</strong> has been approved!
                            </p>

                            <!-- 📦 HIGHLIGHTED DASHED SUCCESS BOX FOR E-RECEIPT -->
                            <div style="background-color: #f0fdf4; border: 2px dashed #22c55e; border-radius: 16px; padding: 22px; text-align: center; margin: 25px 0;">
                                <div style="font-size: 12px; font-weight: 800; color: #166534; letter-spacing: 1px; margin-bottom: 4px;">ELECTRONIC RECEIPT NUMBER</div>
                                <div style="font-size: 26px; font-weight: 900; color: #15803d; font-family: 'Montserrat', sans-serif; letter-spacing: 2px;">{{ $booking->receipt_number }}</div>
                                <p style="margin: 8px 0 0 0; font-size: 12px; color: #16a34a; font-weight: 600;">Generated: {{ $booking->receipt_generated_at ? \Carbon\Carbon::parse($booking->receipt_generated_at)->format('F d, Y h:i A') : 'Now' }}</p>
                            </div>

                            <!-- 📋 DETAILS TABLE -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 20px 0; font-size: 13.5px; background: #f8fafc; border-radius: 14px; padding: 18px; border: 1px solid #e2e8f0;">
                                <tr>
                                    <td style="padding: 6px 0; color: #64748b; font-weight: 600;">Booking Reference:</td>
                                    <td style="padding: 6px 0; color: #023e8a; font-weight: 800; text-align: right;">#{{ $booking->id }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; color: #64748b; font-weight: 600;">Accommodation:</td>
                                    <td style="padding: 6px 0; color: #0f172a; font-weight: 700; text-align: right;">{{ $booking->accommodations }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; color: #64748b; font-weight: 600;">Check-in Date:</td>
                                    <td style="padding: 6px 0; color: #0f172a; font-weight: 700; text-align: right;">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }} (2:00 PM)</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; color: #64748b; font-weight: 600;">Check-out Date:</td>
                                    <td style="padding: 6px 0; color: #0f172a; font-weight: 700; text-align: right;">{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }} (12:00 NN)</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; color: #64748b; font-weight: 600;">Total Guests:</td>
                                    <td style="padding: 6px 0; color: #0f172a; font-weight: 700; text-align: right;">{{ $booking->number_of_guests }} Guests</td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0 0 0; color: #023e8a; font-weight: 800; font-size: 15px; border-top: 1px dashed #cbd5e1;">Grand Total:</td>
                                    <td style="padding: 10px 0 0 0; color: #059669; font-weight: 900; font-size: 17px; text-align: right; border-top: 1px dashed #cbd5e1;">₱{{ number_format(($booking->breakdown['total'] ?? $booking->net_total ?? 0), 2) }}</td>
                                </tr>
                            </table>

                            <!-- 🔘 CALL TO ACTION BUTTON -->
                            <div style="text-align: center; margin: 30px 0;">
                                <a href="{{ url('/my-bookings') }}" style="background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; padding: 14px 32px; border-radius: 30px; font-size: 14px; font-weight: 800; text-decoration: none; display: inline-block; font-family: 'Montserrat', sans-serif; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.35);">
                                    📄 View E-Receipt &amp; Booking Status ➔
                                </a>
                            </div>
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