<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Audition Application</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #070A12; color: #F4EFEA; padding: 32px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #0B111E; border: 1px solid #DFBE88; border-radius: 12px; padding: 28px;">
        <h1 style="color: #DFBE88; font-family: Georgia, serif; margin-top: 0;">CASTLIX — Audition Application</h1>
        <p style="color: #F4EFEA; opacity: 0.85;">New application for <strong>{{ $application->castingCall->title }}</strong>.</p>

        <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
            <tr>
                <td style="padding: 8px 0; color: #DFBE88; width: 150px;">Applicant:</td>
                <td style="padding: 8px 0; color: #F4EFEA;">{{ $application->applicant_name }} ({{ $application->age }} yrs)</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #DFBE88;">City:</td>
                <td style="padding: 8px 0; color: #F4EFEA;">{{ $application->city }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #DFBE88;">Phone:</td>
                <td style="padding: 8px 0; color: #F4EFEA;">{{ $application->phone }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #DFBE88;">Email:</td>
                <td style="padding: 8px 0; color: #F4EFEA;">{{ $application->email }}</td>
            </tr>
            @if($application->portfolio_link)
            <tr>
                <td style="padding: 8px 0; color: #DFBE88;">Portfolio:</td>
                <td style="padding: 8px 0;"><a href="{{ $application->portfolio_link }}" style="color: #DFBE88;">{{ $application->portfolio_link }}</a></td>
            </tr>
            @endif
            @if($application->audition_video_url)
            <tr>
                <td style="padding: 8px 0; color: #DFBE88;">Audition Video:</td>
                <td style="padding: 8px 0;"><a href="{{ $application->audition_video_url }}" style="color: #DFBE88;">{{ $application->audition_video_url }}</a></td>
            </tr>
            @endif
        </table>

        @if($application->notes)
        <div style="margin-top: 16px; padding: 14px; background-color: #131B2E; border-radius: 8px;">
            <strong style="color: #DFBE88;">Notes:</strong>
            <p style="color: #F4EFEA; margin-bottom: 0; white-space: pre-line;">{{ $application->notes }}</p>
        </div>
        @endif
    </div>
</body>
</html>
