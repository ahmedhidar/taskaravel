<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Application Submitted</title>
</head>
<body style="background-color:#f8f9fa; font-family: Arial, sans-serif; margin:0; padding:0;">
    <div style="max-width:600px; margin:40px auto; background-color:#ffffff; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); overflow:hidden;">
        <div style="background-color:#0d6efd; color:#fff; padding:20px; text-align:center;">
            <h2 style="margin:0;">New Application Submitted</h2>
        </div>
        <div style="padding:25px;">
            <p style="font-size:16px; color:#333;">A new application has been submitted with the following details:</p>

            <table style="width:100%; border-collapse:collapse; margin-top:15px;">
                <tr>
                    <td style="padding:8px; font-weight:bold; color:#0d6efd; width:35%;">Name:</td>
                    <td style="padding:8px; color:#333;">{{ $application->user->name }}</td>
                </tr>
                <tr style="background-color:#f8f9fa;">
                    <td style="padding:8px; font-weight:bold; color:#0d6efd;">Email:</td>
                    <td style="padding:8px;">{{ $application->contact_email }}</td>
                </tr>
                <tr>
                    <td style="padding:8px; font-weight:bold; color:#0d6efd;">Phone:</td>
                    <td style="padding:8px;">{{ $application->contact_phone }}</td>
                </tr>
                <tr style="background-color:#f8f9fa;">
                    <td style="padding:8px; font-weight:bold; color:#0d6efd;">Date of Birth:</td>
                    <td style="padding:8px;">{{ $application->date_of_birth }}</td>
                </tr>
                <tr>
                    <td style="padding:8px; font-weight:bold; color:#0d6efd;">Gender:</td>
                    <td style="padding:8px;">{{ ucfirst($application->gender) }}</td>
                </tr>
                <tr style="background-color:#f8f9fa;">
                    <td style="padding:8px; font-weight:bold; color:#0d6efd;">Country:</td>
                    <td style="padding:8px;">{{ $application->country }}</td>
                </tr>
                <tr>
                    <td style="padding:8px; font-weight:bold; color:#0d6efd;">Comments:</td>
                    <td style="padding:8px;">{{ $application->comments ?? 'N/A' }}</td>
                </tr>
            </table>

            <div style="margin-top:25px; text-align:center;">
            </div>
        </div>
        <div style="background-color:#f1f1f1; color:#555; padding:15px; text-align:center; font-size:13px;">
            <p style="margin:0;">This is an automated message from your system.</p>
        </div>
    </div>
</body>
</html>
