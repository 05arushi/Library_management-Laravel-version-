<!DOCTYPE html>
<html>
    <head>
        <title>{{$subject}}</title>
        <style>
            .setbox {       
            border: 2px solid #ddd;
            border-radius: 4px;
            margin-right: 50px;
            margin-bottom: 30px;
            padding: 4px 16px;
            color:black;
        }
        p {
            font-size: 12pt; 
        }
        .bookbox {
            margin-bottom: 20px;
            padding: 10px;
            border: 5px solid #ddd;
            /* background-color: #a1ded5; */
            border-radius: 18px;
            color:black;
        }
        </style>
    </head>
    <body>
        <p>Dear {{$details['studname']}},</p>
        <p>I hope this email finds you well.</p>
        <p>We would like to inform you that the following book(s) have been issued to the student listed below:</p>

        <div class="setbox">
            @if($details['role'] == 'student')
                <h3>Student Name: {{$details['studname']}}</h3>
                <h3>Enrollment id: {{$details['Enrollmentid']}}</h3>
            @else
                <h3>Staff Name: {{$details['studname']}}</h3>
                <h3>User Name: {{$details['Enrollmentid']}}</h3>
            @endif
    
            <h4>Books for Approval:</h4>
            <div class="bookbox">
                {!! $details['bookdetails'] !!}
            </div>
        </div>

        <div>
            <p><b>Note:</b><br>1.A fine of 5 rupees per day will be charged for late book returns.<br></p>
                <p>2.Books can be renewed online if outstanding dues cleared before issuing new books.</p>
                <p>3.Unpaid fines will result in a suspension of borrowing privileges.</p>
        </div>

        <p>Please feel free to reach out if you have any questions or need further assistance.</p>
        <p>Best regards</p>
    </body>
</html>
