<!doctype html>
<html lang="en"><body style="margin:0;background:#f7f4ee;color:#2e1d03;font-family:Arial,sans-serif">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr><td style="padding:40px 18px">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;margin:auto;background:#fffdf8;border:1px solid #e2d9ca">
<tr><td style="padding:34px"><p style="margin:0 0 8px;color:#a67814;font-size:12px;letter-spacing:2px;text-transform:uppercase">Kshetram Realty</p><h1 style="margin:0 0 20px;font-family:Georgia,serif;font-weight:400">Your admin access is ready</h1><p>Hello {{ $adminName }},</p><p>An administrator has created an account for you. Use the credentials below to sign in:</p>
<div style="margin:24px 0;padding:20px;background:#f7f4ee;border-left:4px solid #d4a857"><p style="margin:0 0 10px"><strong>Email:</strong> {{ $adminEmail }}</p><p style="margin:0"><strong>Password:</strong> {{ $plainPassword }}</p></div>
<p><a href="{{ route('admin.login') }}" style="display:inline-block;padding:13px 22px;background:#e1a827;color:#462d05;text-decoration:none;font-weight:bold">Sign in to admin panel</a></p><p style="margin-top:24px;color:#77694f;font-size:13px">For security, please change this password from My Profile after signing in. Your access is limited to the permissions assigned by the administrator.</p></td></tr>
</table></td></tr></table></body></html>
