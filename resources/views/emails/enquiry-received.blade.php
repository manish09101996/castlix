<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New CASTLIX Enquiry</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #070A12; color: #F4EFEA; padding: 32px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #0B111E; border: 1px solid #DFBE88; border-radius: 12px; padding: 28px;">
        <h1 style="color: #DFBE88; font-family: Georgia, serif; margin-top: 0;">CASTLIX — New Enquiry</h1>
        <p style="color: #F4EFEA; opacity: 0.85;">A new enquiry has been submitted on the CASTLIX platform.</p>

        <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
            <tr>
                <td style="padding: 8px 0; color: #DFBE88; width: 140px;">Name:</td>
                <td style="padding: 8px 0; color: #F4EFEA;">{{ $enquiry->name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #DFBE88;">Email:</td>
                <td style="padding: 8px 0; color: #F4EFEA;">{{ $enquiry->email }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #DFBE88;">Phone:</td>
                <td style="padding: 8px 0; color: #F4EFEA;">{{ $enquiry->phone }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #DFBE88;">Enquiry Type:</td>
                <td style="padding: 8px 0; color: #F4EFEA;">{{ ucwords(str_replace('_', ' ', $enquiry->enquiry_type)) }}</td>
            </tr>
        </table>

        @if(!empty($enquiry->talent_profile_ids))
            <div style="margin: 16px 0; padding: 12px; background-color: #131B2E; border-radius: 8px;">
                <strong style="color: #DFBE88;">Requested Talent Profiles:</strong>
                <ul style="margin: 8px 0 0 18px; color: #F4EFEA;">
                    @foreach($enquiry->shortlisted_talents as $talent)
                        <li>{{ $talent->full_name }} ({{ $talent->category_label }}, {{ $talent->city?->name }})</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="margin-top: 16px; padding: 14px; background-color: #131B2E; border-radius: 8px;">
            <strong style="color: #DFBE88;">Message:</strong>
            <p style="color: #F4EFEA; margin-bottom: 0; white-space: pre-line;">{{ $enquiry->message }}</p>
        </div>
    </div>
</body>
</html>
