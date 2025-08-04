$(document).ready(function() {
    // Set CSRF token globally for all AJAX requests
    var token = $('meta[name="csrf-token"]').attr('content');
    if (token) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': token
            }
        });
    }

     //jquery till the page is loaded
     $('.circle-container').fadeIn();
     // Once the window is fully loaded, fade out the loader
     $(window).on('load', function() {
        $('.circle-container').fadeOut();
     });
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
         studentid : "{{session('id')}}",
        // _token: '{{csrf_token()}}'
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
