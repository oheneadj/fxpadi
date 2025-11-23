<!DOCTYPE html>
<html>

<head>
    <title>Team Invitation</title>
</head>

<body style="font-family: sans-serif; color: #333; line-height: 1.6;">
    <div style="max-w-600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #5347CE;">Hello!</h2>
        <p>You have been invited to join the team <strong>{{ $teamName }}</strong> on Nexus.</p>
        <p>Click the button below to accept the invitation and join the team:</p>
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $inviteUrl }}"
                style="background-color: #5347CE; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;">Join
                Team</a>
        </div>
        <p>If you did not expect this invitation, you can safely ignore this email.</p>
        <hr style="border: none; border-top: 1px solid #eee; margin-top: 30px;">
        <p style="font-size: 12px; color: #999;">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </p>
    </div>
</body>

</html>