<?php

namespace App\Http\Controllers;

use Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Mail\MailModel;
use App\Models\PasswordReset;
use Symfony\Component\Mailer\Exception\TransportException;
use Exception;

class MailController extends Controller
{
    function send(Request $request) {

        $missingVariables = [];
        $requiredEnvVariables = [
            'MAIL_MAILER',
            'MAIL_HOST',
            'MAIL_PORT',
            'MAIL_USERNAME',
            'MAIL_PASSWORD',
            'MAIL_FROM_ADDRESS',
            'MAIL_FROM_NAME',
        ];
    
        foreach ($requiredEnvVariables as $envVar) {
            if (empty(env($envVar))) {
                $missingVariables[] = $envVar;
            }
        }
    
        if (empty($missingVariables)) {

            $token = PasswordReset::generateToken($request->email);

            $mailData = [
                'token' => $token,
            ];

            try {
                Mail::to($request->email)->send(new MailModel($mailData));
                $status = 'Success! An email has been sent to ' . $request->email;
            } catch (TransportException $e) {
                $status = 'SMTP connection error occurred during the email sending process to ' . $request->email;
            } catch (Exception $e) {
                $status = 'An unhandled exception occurred during the email sending process to ' . $request->email;
            }
        } else {
            $status = 'The SMTP server cannot be reached due to missing environment variables:';
        }
        
        $request->session()->flash('status', $status);
        $request->session()->flash('details', $missingVariables);
        return redirect()->route('password.forgot');
    }
}