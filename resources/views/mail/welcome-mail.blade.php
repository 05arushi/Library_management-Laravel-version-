<!DOCTYPE html>
<html>

<head>
    <title>{{ $subject }}</title>
    <style>
        .setbox {
            border: 2px solid #ddd;
            border-radius: 4px;
            margin-right: 50px;
            margin-bottom: 30px;
            padding: 4px 16px;
            color: black;
        }

        p {
            font-size: 12pt;
        }
    </style>
</head>

<body>
    <h3>{{ $mailmassage }}</h3>
    <div class="setbox">
        @if (is_array($details) && count($details) == 2 && $api_token == ' ')
            <h3>Username: {{ $details['loginid'] }}</h3>
            <h3>Password: {{ $details['Password'] }}</h3>
        @elseif(is_array($details) && count($details) == 2)
            <h3>Login id: {{ $details['loginid'] }}</h3>
            <h3>Password: {{ $details['Password'] }}</h3>
            <p>To change password? <a href="{{ url('/') }}/changepass?token={{ $api_token }}">Click Here!</a></p>
        @elseif(is_array($details) && count($details) == 1)
            <h3> Enrollment id:{{ $details['loginid'] }}</h3>
            @if ($tech == 'laravel')
                <p>To change password?<a
                        href = "{{ url('/') }}/changepass?token={{ $api_token }}&user_id={{ $details['loginid'] }}">Click
                        Here!</a></p>
            @else
                <p>To change password?<a
                        href = "http://localhost:5173/changepass?token={{ $api_token }}&user_id={{ $details['loginid'] }}">Click
                        Here!</a></p>
            @endif
        @else
            <h3>Here is the link to change your password:</h3>
            @if ($tech == 'laravel')
                <p>To change password? <a href="{{ url('/') }}/changepass?token={{ $api_token }}">Click
                        Here!</a></p>
            @else
                <p>To change password? <a href="http://localhost:5173/changepassword?token={{ $api_token }}">Click
                        Here!</a></p>
            @endif
        @endif
    </div>
    <p>THE GIVEN LINK WILL AUTOMATICALLY EXPIER WITHIN 1 HOUR</p>
    <p>
</body>

</html>
