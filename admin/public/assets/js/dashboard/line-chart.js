am4core.useTheme(am4themes_animated);
var chart = am4core.create("lineChart", am4charts.XYChart);
var lineStyle = getComputedStyle(document.body);
const urlSearchParams = new URLSearchParams(window.location.search);
const params = Object.fromEntries(urlSearchParams.entries());

/* ======================================
* Add data
====================================== */
chart.dataSource.url = `/dashboard/chart/${params?.grade ?? 1}`;
// chart.data = [{
//     "year": "2018",
//     "value": 30
// }, {
//     "year": "2019",
//     "value": 20
// }, {
//     "year": "2020",
//     "value": 45
// }, {
//     "year": "2021",
//     "value": 50
// }, {
//     "year": "2022",
//     "value": 65
// }];

/* ======================================
* Fomat date (Year)
====================================== */
// chart.dateFormatter.inputDateFormat = "yyyy";

/* ======================================
* Create axes (Axes appearance)
====================================== */
var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
categoryAxis.startLocation = 0.2;
categoryAxis.endLocation = 0.8;
categoryAxis.dataFields.category = "category";

categoryAxis.renderer.grid.template.strokeWidth = 0;
categoryAxis.renderer.minGridDistance = 50;
categoryAxis.renderer.labels.template.fill = am4core.color(lineStyle.getPropertyValue("--body-txt-inverse").trim());
valueAxis.min = 0;
valueAxis.renderer.grid.template.strokeWidth = 0;
valueAxis.renderer.labels.template.fill = am4core.color(lineStyle.getPropertyValue("--body-txt-inverse").trim());


/* ======================================
* Create series (series appearance)
====================================== */
var series = chart.series.push(new am4charts.LineSeries());
series.stroke = am4core.color("#E4007E");
series.dataFields.valueY = "value";
series.dataFields.categoryX = "category";
series.tooltipText = "{value}"
series.strokeWidth = 3;
series.minBulletDistance = 15;
series.fillOpacity = 1;
series.tensionX = 0.6;

var gradient = new am4core.LinearGradient();
gradient.addColor(am4core.color("rgba(255, 255, 255, 0)"));
gradient.addColor(am4core.color("rgba(217, 2, 122, 0.3)"));
gradient.rotation = -90;
series.fill = gradient;

/* ======================================
* Make bullets grow on hover (bullet appearance)
====================================== */
var lineStyle = getComputedStyle(document.body);

var bullet = series.bullets.push(new am4charts.CircleBullet());
bullet.circle.strokeWidth = 3;
bullet.circle.radius = 5;
bullet.circle.fill = am4core.color(lineStyle.getPropertyValue("--bg-inverse").trim());

var bullethover = bullet.states.create("hover");
bullethover.properties.scale = 1.3;

/* ======================================
* Make a pinning cursor (tooltip appearance)
====================================== */
chart.cursor = new am4charts.XYCursor();
chart.cursor.behavior = "panXY";
chart.cursor.xAxis = categoryAxis;
chart.cursor.snapToSeries = series;

series.tooltipText =
    `Total Santri
    {valueY}`;
series.name = "Total Santri";
series.tooltip.getFillFromObject = false;
series.tooltip.background.fill = am4core.color("#E4007E");
series.tooltip.background.strokeWidth = 1;
series.tooltip.background.strokeFill = am4core.color("#FFFFFF");
series.tooltip.label.padding(10, 16, 10, 16);
series.tooltip.background.cornerRadius = 8;
series.tooltip.pointerOrientation = "horizontal";

var shadow = series.tooltip.background.filters.getIndex(0);
shadow.dx = 0;
shadow.dy = 5;
shadow.blur = 8;
shadow.color = am4core.color("#E4007E");