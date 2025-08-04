<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\dataemail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class emailController extends Controller
{
    public function sendEmail($loginid,$password,$api_token,$mailview,$tech='laravel'){
        $toEmail = "arushidubey953@gmail.com";
        $message = "Hello there Welcome to the Library";
        $subject = "Login Credentials";
        if($loginid && $password){
            $details = [
                'loginid' => $loginid,
                'Password' => $password,
            ];
        }
        elseif($loginid){
            $details = [
                'loginid' => $loginid,
            ];
        }else{
            $details = null;
        }
        $mailview = "loginmail";
        $msg = Mail::to($toEmail)->send(new dataemail($message,$subject,$details,$api_token,$mailview,$tech));
        //dd($msg);
    }

    public function sendadminmail($bookname,$bk_author,$bk_publisher,$stud_name,$stud_id,$role,$api_token,$tech='laravel'){
        $toEmail = "arushidubey953@gmail.com";
        $message = "These are the books for approval";
        $subject = "book approval";
        $bookDetails = '';
        foreach ($bookname as $index => $book) {
            $bookDetails .= "<br>
                            Name: " . $book . "<br>
                            Author: " . $bk_author[$index] . "<br>
                            Publisher: " . $bk_publisher[$index] . "<br><br>";
            }

            $details = [
                'bookdetails' => $bookDetails,
                'studname' => $stud_name,
                'Enrollmentid' => $stud_id,
                'role'=>$role
            ];     

        $mailview = "bookrequest";
        $msg = Mail::to($toEmail)->send(new dataemail($message,$subject,$details,$api_token,$mailview,$tech));
    }

    public function sendstudentmail($bookname,$bk_author,$bk_publisher,$stud_name,$stud_id,$role,$api_token,$tech='laravel'){
        
        $toEmail = "arushidubey953@gmail.com";
        $message = "books are approved";
        $subject = "Book issued";
        $bookDetails = '';
        foreach ($bookname as $index => $book) {

            $bookDetails .= "<br>
                             Name: " . htmlspecialchars($book) . "<br>
                             Author: " . htmlspecialchars($bk_author[$index]) . "<br>
                             Publisher: " . htmlspecialchars($bk_publisher[$index]) . "<br><br>";
            }

        $details = [
            'bookdetails' => $bookDetails,
            'studname' => $stud_name,
            'Enrollmentid' => $stud_id,
            'role'=>$role,
        ];

        $mailview = "approvedbook";
        $msg = Mail::to($toEmail)->send(new dataemail($message,$subject,$details,$api_token,$mailview,$tech));
    }

    public function bookreturned($bookname,$bk_author,$bk_publisher,$stud_name,$stud_id,$role,$api_token,$tech='laravel'){

        $toEmail = "arushidubey953@gmail.com";
        $message = "Book Returned";
        $subject = "Book Returned";
        $bookDetails = '';
        $bookDetails .= "<br>
                        Name: " . htmlspecialchars($bookname) . "<br>
                        Author: " . htmlspecialchars($bk_author) . "<br>
                        Publisher: " . htmlspecialchars($bk_publisher) . "<br><br>";

        $details = [
            'bookdetails' => $bookDetails,
            'studname' => $stud_name,
            'Enrollmentid' => $stud_id,
            'role'=>$role,
        ];

        $mailview = "returnbook";
        $msg = Mail::to($toEmail)->send(new dataemail($message,$subject,$details,$api_token,$mailview,$tech));

        $mailview = "returnbookadmin";
        $msg = Mail::to($toEmail)->send(new dataemail($message,$subject,$details,$api_token,$mailview,$tech));
    }

    public function approvalcancelled($bookname,$bk_author,$bk_publisher,$stud_name,$stud_id,$role,$api_token,$tech='laravel'){

        $toEmail = "arushidubey953@gmail.com";
        $message = "Book approval request cancelled";
        $subject = "Approval Request Cancelled";
        $bookDetails = '';
        foreach ($bookname as $index => $book) {
            $bookDetails .= "<br>
            Name: " . htmlspecialchars($book) . "<br>
            Author: " . htmlspecialchars($bk_author[$index]) . "<br>
            Publisher: " . htmlspecialchars($bk_publisher[$index]) . "<br><br>";
        }
        $details = [
            'bookdetails' => $bookDetails,
            'studname' => $stud_name,
            'Enrollmentid' => $stud_id,
            'role'=>$role,
        ];

        $mailview = "bookreqcancelled";
        $msg = Mail::to($toEmail)->send(new dataemail($message,$subject,$details,$api_token,$mailview,$tech));

        $mailview = "reqcancelledadmin";
        $msg = Mail::to($toEmail)->send(new dataemail($message,$subject,$details,$api_token,$mailview,$tech));
    }
}
