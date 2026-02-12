<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Receipt</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, Helvetica, sans-serif; background-color: #f4f4f4;">
    <table role="presentation" style="width: 100%; border-collapse: collapse; background-color: #f4f4f4;">
        <tr>
            <td style="padding: 20px 0;">
                <table role="presentation" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center; border-radius: 8px 8px 0 0;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 28px; font-weight: bold;">Transaction Receipt</h1>
                            <p style="margin: 10px 0 0 0; color: #ffffff; font-size: 14px; opacity: 0.9;">{{ $transaction->transaction_date->format('F d, Y') }}</p>
                        </td>
                    </tr>

                    <!-- Transaction Details -->
                    <tr>
                        <td style="padding: 30px;">
                            <h2 style="margin: 0 0 20px 0; color: #333333; font-size: 18px; font-weight: bold; border-bottom: 2px solid #667eea; padding-bottom: 10px;">Transaction Details</h2>

                            <p style="margin: 10px 0; color: #555555; font-size: 14px; line-height: 1.6;">
                                <strong style="color: #333333;">Transaction Number:</strong> {{ $transaction->transaction_number }}
                            </p>

                            <p style="margin: 10px 0; color: #555555; font-size: 14px; line-height: 1.6;">
                                <strong style="color: #333333;">Type:</strong> {{ ucfirst($transaction->type) }}
                            </p>

                            <p style="margin: 10px 0; color: #555555; font-size: 14px; line-height: 1.6;">
                                <strong style="color: #333333;">Amount:</strong> ₱{{ number_format($transaction->amount, 2) }}
                            </p>

                            <p style="margin: 10px 0; color: #555555; font-size: 14px; line-height: 1.6;">
                                <strong style="color: #333333;">Balance After:</strong> ₱{{ number_format($transaction->balance_after, 2) }}
                            </p>

                            @if($transaction->payment_method)
                            <p style="margin: 10px 0; color: #555555; font-size: 14px; line-height: 1.6;">
                                <strong style="color: #333333;">Payment Method:</strong> {{ ucfirst($transaction->payment_method) }}
                            </p>
                            @endif

                            @if($transaction->reference_number)
                            <p style="margin: 10px 0; color: #555555; font-size: 14px; line-height: 1.6;">
                                <strong style="color: #333333;">Reference Number:</strong> {{ $transaction->reference_number }}
                            </p>
                            @endif

                            @if($transaction->notes)
                            <p style="margin: 10px 0; color: #555555; font-size: 14px; line-height: 1.6;">
                                <strong style="color: #333333;">Notes:</strong> {{ $transaction->notes }}
                            </p>
                            @endif

                            <h2 style="margin: 25px 0 20px 0; color: #333333; font-size: 18px; font-weight: bold; border-bottom: 2px solid #667eea; padding-bottom: 10px;">Account Information</h2>

                            <p style="margin: 10px 0; color: #555555; font-size: 14px; line-height: 1.6;">
                                <strong style="color: #333333;">Account Number:</strong> {{ $transaction->account->account_number }}
                            </p>

                            <p style="margin: 10px 0; color: #555555; font-size: 14px; line-height: 1.6;">
                                <strong style="color: #333333;">Customer Name:</strong> {{ $transaction->account->customer->name }}
                            </p>

                            <p style="margin: 10px 0; color: #555555; font-size: 14px; line-height: 1.6;">
                                <strong style="color: #333333;">Current Account Status:</strong> {{ ucfirst($transaction->account->status) }}
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9f9f9; padding: 20px 30px; text-align: center; border-radius: 0 0 8px 8px;">
                            <p style="margin: 0; color: #999999; font-size: 12px; line-height: 1.6;">
                                This is an automated email. Please do not reply to this message.
                            </p>
                            <p style="margin: 10px 0 0 0; color: #999999; font-size: 12px; line-height: 1.6;">
                                © 2026 Email Demo System. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
