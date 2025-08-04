<!DOCTYPE html>
<html>
    <head>
        <title>{{$subject}}</title>
        <style>
            .setbox{       
                /* background: #04967F; #22b39c */
                border: 2px solid #ddd;
                border-radius: 4px;
                margin-right: 50px;
                margin-bottom: 30px;
                padding: 4px 16px;
                /* text-align:center; */
                color:black;
            }
            .bookbox{
                margin-bottom: 20px;
                padding: 10px;
                border: 5px solid #ddd;
                /* background-color: #a1ded5; */
                color:black;
                border-radius: 18px;
            }
        </style>
    </head>
    <body>

        {{-- <h3>{{$mailmassage}}</h3> --}}
        <div class="setbox">
            @if($details['role'] == 'student')
                <h3>Student Name: {{$details['studname']}}</h3>
                <h3>Enrollment id: {{$details['Enrollmentid']}}</h3>
            @else
                <h3>Staff Name: {{$details['studname']}}</h3>
                <h3>User id: {{$details['Enrollmentid']}}</h3>
            @endif
            
            <h4>Books for Approval:</h4>
            <div class = "bookbox">
                {!! $details['bookdetails'] !!}
            </div>

            <p>To approve request : <a href="{{url('/')}}/requestbook">Click Here!</a></p>
        </div>
    </body>
</html>
