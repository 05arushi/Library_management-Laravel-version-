@include('masterfiles.headerfiles')

<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<body>
    <div id="mainLayout">
        @include('masterfiles.sidebar')
        @include('masterfiles.header')
    {{-- @include('masterfiles.loader') --}}
        <div class="mainBody">
            @if(session('role') == 'student' || session('role') == 'Staff')
                <div  class="row">
                    <div class="col-lg-12">
                        <div class="container mt-5">
                            <div class="dashboard-card p-4">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <p>
                                        @php
                                            echo now()->format('F j, Y');
                                        @endphp
                                        </p>
                                        <h2>Welcome , <span class="fw-bold">{{$userdata->first_name}} {{$userdata->last_name}}</span> <span class="emoji">👋</span></h2>
                                        @if(session('role') == 'student')
                                        <h4><b>Enrollment Id: </b>{{$userdata->enrollment_id}}</h4>
                                        @else
                                        <h4><b>Username: </b>{{$userdata->username}}</h4>
                                        @endif
                                        <p>Catch Up on Everything Happening in Your Library!</p>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <img src="img/cardimg.png" class="img-fluid" alt="Illustration">
                                    </div>                           
                                </div>
                                @if(session('role') == 'student')
                                    <div class="row mt-3">
                                        <div class="col-md-3">
                                            <div class="stats-card">
                                                <p>Course</p>
                                                <span>{{$userdata->course}}({{$userdata->cabb}})</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="stats-card">
                                                <p>Issued Books(Active)</p>
                                                <span style="color: green;">{{$userdata->issbooks}}</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="stats-card">
                                                <p>Pending Requests</p>
                                                <span>{{$userdata->pendingreq}} ⏳</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="stats-card">
                                                <p>Fine Generated</p>
                                                <span style="color: red;">{{$userdata->total_fine}} 💸</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="container mt-5">
                            <div class="dashboard-card p-4" >
                                <div class="col-md" style="height: 500px;">
                                    <h2><span class="emoji">📌</span>Libraray Rules</h2><br>
                                    <ul>
                                        <li><b>📍Late Return Fine</b><br><br> A fine of 5 rupees per day will be charged for late book returns.</li><br>
                                        <li><b>📍Book Borrowing Limit</b><br><br> Each student can borrow a maximum of 2 copies of the same book.</li><br>
                                        <li><b>📍
                                            Renewal Policy</b><br><br> Books can be renewed online if  
                                            outstanding dues cleared before issuing new books.</li><br>
                                        <li><b>📍Account Suspension</b><br><br> Unpaid fines will result in a suspension of borrowing privileges.</li><br>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="container mt-5">
                            <div class="dashboard-card p-4" >
                                <div class="col-md"  style="height: 500px;">
                                    <div id="chartdiv"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                {{-- admin dashboard --}}
                <div  class="row">
                    <div class="col-lg-12">
                        <div class="container mt-5">
                            <div class="dashboard-card p-4">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <p>
                                        @php
                                            echo now()->format('F j, Y');
                                        @endphp
                                        </p>
                                        <h2>Welcome , <span class="fw-bold">{{$userdata->name}}</span> <span class="emoji">👋</span></h2> 
                                        <p>Catch Up on Everything Happening in Your Library!</p>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <img src="img/cardimg.png" class="img-fluid" alt="Illustration">
                                    </div>                           
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="container mt-5 cards-row">
                            {{-- card1 here --}}
                            <div class="custom-card" >
                                <div>
                                    <h3>{{$userdata->totalstu}}</h3>
                                    <p class="mb-0" style="font-size: 17px;">Total Students</p>
                                </div>
                                <div class="icon-circle">
                                    <i class="material-icons">person</i>
                                </div>
                            </div>
                            {{-- card2 here --}}
                            <div class="custom-card" >
                                <div>
                                    <h3>{{$userdata->totalbk}}</h3>
                                    <p class="mb-0" style="font-size: 17px;">Total Books</p>
                                </div>
                                <div class="icon-circle">
                                    <i class="material-icons" style="font-size: 17px;">library_books</i>
                                </div>
                            </div>
                            {{-- card3 here --}}
                            <div class="custom-card" >
                                <div>
                                    <h3>{{$userdata->issbooks}}</h3>
                                    <p class="mb-0">Issued books</p>
                                </div>
                                <div class="icon-circle">
                                    <i class="material-icons">book</i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- datatable for Bookoverdue list --}}
                <div  class="row">
                    <div class="col-lg-12">
                        <div class="container mt-5">
                            <div class="dashboard-card p-4">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h4>Overdue BookLists</h4> 
                                    </div>     
                                    <div class="table-responsive table-verticalScrolled">
                                        <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Enrollment ID</th>
                                                <th>Student Name</th>
                                                <th>Bookname</th>
                                                <th>OverDue By</th>
                                                <th>Status</th>
                                                <th>Fine</th>
                                            </tr>
                                        </thead>
        
                                        <tbody>
                                            @if(count($userdata->overdue) == 0)
                                                <tr><td colspan="6" style=" text-align: center;">No OverDue Books</td></tr>
                                            @else
                                            @foreach($userdata->overdue as $data)
                                            <tr>
                                                <td>{{$data->enrollid}}</td>
                                                <td>{{$data->fname}}.{{$data->lname}}</td>
                                                <td>{{$data->bookname}}</td>
                                                <td>{{$data->dueby}}</td>
                                                <td>{{$data->status}}</td>
                                                <td>{{$data->fine}}</td>
                                            </tr>
                                            @endforeach
                                            @endif
                                        </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    @include('masterfiles.footerfiles')
</body>

{{-- <script src="{{ asset('js/home.js') }}"></script> --}}

<script>
$(document).ready(function() {
    $('body').append('<div class="loader-container"><div class="loader"></div></div>');
    $('.loader-container').css({
        'position': 'fixed',
        'top': '0',
        'left': '0',
        'right': '0',
        'bottom': '0',
        'background-color': 'rgba(0, 0, 0, 0.5)', 
        'display': 'flex',
        'justify-content': 'center',
        'align-items': 'center',
        'z-index': '9999'
    });

    $('.loader').css({
        'border': '8px solid #f3f3f3', 
        'border-top': '8px solid #3498db', 
        'border-radius': '50%',
        'width': '50px',
        'height': '50px',
        'animation': 'spin 1s linear infinite'
    });

    $('<style>')
        .prop('type', 'text/css')
        .html(`@keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }`)
        .appendTo('head');
        
    $('body').css('overflow', 'hidden');

    // Improved load handling:
    if (document.readyState === "complete") {
        hideLoader();
    } else {
        $(window).on('load', hideLoader);
    }

    function hideLoader() {
        $('.loader-container').fadeOut(500, function() {
            $('body').css('overflow', 'auto');
            $(this).remove(); 
        });
    }
});



    am5.ready(function() {

        // Create root element
        // https://www.amcharts.com/docs/v5/getting-started/#Root_element
        var root = am5.Root.new("chartdiv");

        // Set themes
        // https://www.amcharts.com/docs/v5/concepts/themes/
        root.setThemes([
        am5themes_Animated.new(root)
        ]);

        // Create chart
        // https://www.amcharts.com/docs/v5/charts/percent-charts/pie-chart/
        var chart = root.container.children.push(
        am5percent.PieChart.new(root, {
            endAngle: 270,
            layout: root.verticalLayout,
            innerRadius: am5.percent(60)
        })
        );

        // Create series
        // https://www.amcharts.com/docs/v5/charts/percent-charts/pie-chart/#Series
        var series = chart.series.push(
        am5percent.PieSeries.new(root, {
            valueField: "value",
            categoryField: "category",
            endAngle: 270
        })
        );

        // Set colors for the pie chart slices
        series.set("colors", am5.ColorSet.new(root, {
            colors: [
                am5.color(0x4c89ff),  
                am5.color(0x1ab7a0), 
                am5.color(0xFC3737),  
            ]
        }));

        series.slices.template.setAll({
            fill: undefined, 
            strokeWidth: 2,
            stroke: am5.color(0xffffff),
            cornerRadius: 10,
            shadowOpacity: 0.1,
            shadowOffsetX: 2,
            shadowOffsetY: 2,
            shadowColor: am5.color(0x000000),
        });

        series.slices.template.states.create("hover", {
            shadowOpacity: 1,
            shadowBlur: 10
        });

        series.ticks.template.set("visible", false);
        series.labels.template.set("visible", false);

        series.states.create("hidden", {
            endAngle: -90
        });

        // Set data
        // https://www.amcharts.com/docs/v5/charts/percent-charts/pie-chart/#Setting_data
        $.ajax({
            url: '/showchartvalue', 
            type: 'GET', 
            data: {
            studentid : {{session('id')}},
            _token: '{{csrf_token()}}'
            },
            success: function(response) {
                //console.log("response: "+response.borrowbk);
                if (response.borrowbk || response.returnbk || response.cancelbk) {
                    series.data.setAll([{
                    category: "Borrowed books",
                    value:response.borrowbk
                    }, {
                    category: "Returned Books",
                    value: response.returnbk
                    }, {
                    category: "Cancelled Requests",
                    value: response.cancelbk
                    }, ]);

                    var legend = chart.children.push(am5.Legend.new(root, {
                        centerX: am5.percent(50),
                        x: am5.percent(50),
                        marginTop: 15,
                        marginBottom: 15,
                    }));

                    legend.markerRectangles.template.adapters.add("fillGradient", function() {
                        return undefined;
                        });
                    legend.data.setAll(series.dataItems);

                }else{
                    series.data.setAll([{
                    category: "No Data",
                    value: 1  
                    }]);

                    // Set the color of the pie chart to transparent white
                    chart.series.each(function (series) {
                        series.slices.template.fill = am5.color("rgba(255, 255, 255, 0.2)"); 
                        series.slices.template.strokeOpacity = 0; 
                    });

                    var legend = chart.children.push(am5.Legend.new(root, {
                        centerX: am5.percent(50),
                        x: am5.percent(50),
                        marginTop: 15,
                        marginBottom: 15,
                    }));

                    legend.data.setAll([{
                        name: "No Data",
                        fill: am5.color(0x000000),
                        stroke: am5.color(0x000000)
                    }]);
                }
            },
            error: function(xhr, status, error) {
                console.log('Error:', error); 
            }
            });

        series.appear(1000, 100);
    });

</script>