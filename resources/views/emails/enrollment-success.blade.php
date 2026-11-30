
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Successful</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f7; font-family: Arial, sans-serif;">

    <div style="padding: 40px 15px;">
        <div style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 10px; overflow: hidden;">

            <div style="padding: 30px; text-align: center; background-color: #16a34a;">
                <h1 style="color: #ffffff; margin: 0; font-size: 26px;">
                    Enrollment Successful!
                </h1>
                <p style="color: #eaffea; margin-top: 10px;">
                    You're officially enrolled in your course.
                </p>
            </div>

            <div style="padding: 30px;">
                <p style="font-size: 16px; color: #333333;">
                    Hello {{ $user->name }},
                </p>

                <p style="font-size: 15px; color: #555555; line-height: 1.6;">
                    Congratulations! Your enrollment has been confirmed.
                    You can now start learning and take the next step in your journey.
                </p>

                <div style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin: 25px 0;">
                    <h2 style="font-size: 20px; color: #111827; margin-top: 0;">
                        {{ $course->title }}
                    </h2>

                    <p style="font-size: 14px; color: #6b7280; line-height: 1.6;">
                        {{ $course->description }}
                    </p>

                    <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;">

                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 15px; color: #555555;">
                            Amount Paid
                        </span>

                        <strong style="font-size: 20px; color: #16a34a;">
                            ${{ number_format($course->price, 2) }}
                        </strong>
                    </div>
                </div>

                <p style="font-size: 15px; color: #555555; line-height: 1.6;">
                    Thank you for choosing us. We wish you an enjoyable and
                    productive learning experience!
                </p>

                <p style="font-size: 15px; color: #333333;">
                    Happy Learning!<br>
                    <strong>{{ config('app.name') }}</strong>
                </p>
            </div>

            <div style="padding: 20px; text-align: center; background-color: #f9fafb;">
                <p style="font-size: 12px; color: #9ca3af; margin: 0;">
                    © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                </p>
            </div>

        </div>
    </div>

</body>
</html>
