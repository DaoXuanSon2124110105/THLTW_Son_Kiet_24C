<!DOCTYPE html>
<html lang="vi">
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; color: #222;">
    <p>Xin chào {{ $name }},</p>
    <p>Mã OTP để đổi mật khẩu của bạn là:</p>
    <p style="font-size: 28px; font-weight: bold; letter-spacing: 6px;">{{ $otp }}</p>
    <p>Mã có hiệu lực trong {{ $minutes }} phút. Tuyệt đối không chia sẻ mã này cho bất kỳ ai.</p>
    <p>Nếu bạn không yêu cầu đổi mật khẩu, hãy bỏ qua email này.</p>
</body>
</html>
