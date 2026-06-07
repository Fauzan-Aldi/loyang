<template>
    <div
        class="relative flex flex-col min-w-0 break-words bg-white w-full mb-6 shadow-sm rounded-xl border border-gray-200/65 select-none"
    >
        <div class="rounded-t-xl mb-0 px-6 py-5 bg-transparent border-b border-gray-100">
            <div class="flex flex-wrap items-center">
                <div class="relative w-full max-w-full flex-grow flex-1">
                    <h6 class="uppercase text-gray-400 mb-1 text-xs font-bold tracking-wider">
                        Performa
                    </h6>
                    <h2 class="text-gray-800 text-lg font-black tracking-tight">
                        Total Pesanan
                    </h2>
                </div>
            </div>
        </div>
        <div class="p-6 flex-auto">
            <div class="relative h-350-px">
                <canvas id="bar-chart"></canvas>
            </div>
        </div>
    </div>
</template>
<script>
import Chart from "chart.js";

export default {
    props: {
        orders_bar_chart: Object
    },
    mounted: function () {
        this.$nextTick(function () {
            let config = {
                type: "bar",
                data: {
                    labels: this.orders_bar_chart.months,
                    datasets: [
                        {
                            label: "Tahun Ini",
                            backgroundColor: "#42b992",
                            borderColor: "#42b992",
                            data: this.orders_bar_chart.current_year,
                            fill: false,
                            barThickness: 8,
                        },
                        {
                            label: "Tahun Lalu",
                            fill: false,
                            backgroundColor: "#fbc02d",
                            borderColor: "#fbc02d",
                            data: this.orders_bar_chart.last_year,
                            barThickness: 8,
                        },
                    ],
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    title: {
                        display: false,
                    },
                    tooltips: {
                        mode: "index",
                        intersect: false,
                        backgroundColor: "#374151",
                        titleFontColor: "#ffffff",
                        bodyFontColor: "#ffffff",
                        borderColor: "#4b5563",
                        borderWidth: 1,
                    },
                    hover: {
                        mode: "nearest",
                        intersect: true,
                    },
                    legend: {
                        labels: {
                            fontColor: "rgba(15, 23, 42, 0.6)",
                            fontFamily: "'Inter', sans-serif",
                        },
                        align: "end",
                        position: "top",
                    },
                    scales: {
                        xAxes: [
                            {
                                display: true,
                                ticks: {
                                    fontColor: "rgba(15, 23, 42, 0.6)",
                                    fontFamily: "'Inter', sans-serif",
                                },
                                gridLines: {
                                    display: false,
                                    color: "rgba(0, 0, 0, 0.05)",
                                    zeroLineColor: "rgba(0, 0, 0, 0.05)",
                                },
                            },
                        ],
                        yAxes: [
                            {
                                display: true,
                                ticks: {
                                    fontColor: "rgba(15, 23, 42, 0.6)",
                                    fontFamily: "'Inter', sans-serif",
                                },
                                gridLines: {
                                    borderDash: [2],
                                    drawBorder: false,
                                    borderDashOffset: [2],
                                    color: "rgba(0, 0, 0, 0.05)",
                                    zeroLineColor: "rgba(0, 0, 0, 0.05)",
                                },
                            },
                        ],
                    },
                },
            };
            let ctx = document.getElementById("bar-chart").getContext("2d");
            window.myBar = new Chart(ctx, config);
        });
    },
};
</script>
