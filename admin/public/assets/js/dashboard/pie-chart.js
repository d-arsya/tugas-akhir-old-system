am4core.useTheme(am4themes_animated);
var chart = am4core.create("pieChart", am4charts.PieChart);
var pieStyle = getComputedStyle(document.body);

/* ======================================
* Add data
====================================== */
chart.dataSource.url = `/dashboard/pie-chart`;

// chart.data = [{
// 		"grade": "Kelas 1",
// 		"value": 70
// 	}, {
// 		"grade": "Kelas 2",
// 		"value": 60
// 	}, {
// 		"grade": "Kelas 3",
// 		"value": 50
// 	}, {
// 		"grade": "Kelas 4",
// 		"value": 40
// 	}, {
// 		"grade": "Kelas 5",
// 		"value": 37
// 	}, {
// 		"grade": "Kelas 6",
// 		"value": 35
// 	}, {
// 		"grade": "Kelas 7",
// 		"value": 30
// 	}, {
// 		"grade": "Keluar",
// 		"value": 12
// 	}, {
// 		"grade": "Lainnya",
// 		"value": 8
// 	}
// ];

/* ======================================
* Add and configure series (Series appearance)
====================================== */
var pieSeries = chart.series.push(new am4charts.PieSeries());
pieSeries.dataFields.value = "value";
pieSeries.dataFields.category = "grade";
pieSeries.slices.template.stroke = am4core.color(pieStyle.getPropertyValue("--bg-inverse").trim());
pieSeries.slices.template.strokeWidth = 1;
pieSeries.slices.template.strokeOpacity = 1;
pieSeries.slices.template.cornerRadius = 6;

var slice = pieSeries.slices.template;
slice.states.getKey("hover").properties.scale = 1.1;

pieSeries.labels.template.disabled = true;
pieSeries.ticks.template.disabled = true;

/* ======================================
* This creates initial animation
====================================== */
pieSeries.hiddenState.properties.opacity = 1;
pieSeries.hiddenState.properties.endAngle = -90;
pieSeries.hiddenState.properties.startAngle = -90;

chart.hiddenState.properties.radius = am4core.percent(0);

/* ======================================
* Make a lagend (Lagend appearance)
====================================== */
chart.legend = new am4charts.Legend();
chart.legend.position = "right";
chart.legend.labels.template.fill = am4core.color(pieStyle.getPropertyValue("--body-txt-inverse").trim());

var marker = chart.legend.markers.template.children.getIndex(0);
marker.cornerRadius(4, 4, 4, 4);
marker.width = 18;
marker.height = 18;
marker.strokeWidth = 0;
marker.strokeOpacity = 0;

chart.legend.valueLabels.template.disabled = true;

pieSeries.colors.list = [
	am4core.color("#E4007E"),
	am4core.color("#E93297"),
	am4core.color("#EC4BA4"),
	am4core.color("#EE65B1"),
	am4core.color("#F17EBD"),
	am4core.color("#F498CB"),
	am4core.color("#F6B1D7"),
	am4core.color("#F9CBE4"),
	am4core.color("#FCE4F1"),
];

/* ======================================
* Make a pinning cursor (tooltip appearance)
====================================== */
pieSeries.tooltip.background.strokeWidth = 1;
pieSeries.tooltip.background.strokeFill = am4core.color("#FFFFFF");
pieSeries.tooltip.label.padding(10, 16, 10, 16);
pieSeries.tooltip.background.cornerRadius = 8;

pieSeries.tooltip.autoTextColor = false;
pieSeries.tooltip.getFillFromObject = false;
pieSeries.tooltip.label.fill  = am4core.color("#FFFFFF");
pieSeries.tooltip.background.fill = am4core.color("#E4007E");

var shadow = pieSeries.tooltip.background.filters.getIndex(0);
shadow.dx = 0;
shadow.dy = 5;
shadow.blur = 8;
shadow.color = am4core.color("#E4007E");