<?php

namespace App\Http\Controllers;

use Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Mail\MailModel;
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

            $encodedEmail = urlencode($request->email);

            $mailData = [
                'email' => $encodedEmail,
            ];

            try {
                Mail::to($request->email)->send(new MailModel($mailData));
                $message = 'Success! An email has been sent to ' . $request->email;
                $status = 'Success!';
            } catch (TransportException $e) {
                $message = 'SMTP connection error occurred during the email sending process to ' . $request->email;
                $status = 'Error!';
            } catch (Exception $e) {
                $message = $e -> getMessage();
                $status = 'Error!';
            }
        } else {
            $status = 'Error!';
            $message = 'The SMTP server cannot be reached due to missing environment variables:';
        }
        
        $request->session()->flash('status', $status);
        $request->session()->flash('message', $message);
        $request->session()->flash('details', $missingVariables);
        return redirect()->route('password.forgot');
    }
}