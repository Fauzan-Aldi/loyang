<template>
    <div
        class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-sm rounded-xl bg-white border border-gray-200/65 select-none"
    >
        <div class="rounded-t-xl mb-0 px-6 py-5 bg-transparent border-b border-gray-100">
            <div class="flex flex-wrap items-center">
                <div class="relative w-full max-w-full flex-grow flex-1">
                    <h6 class="uppercase text-gray-400 mb-1 text-xs font-bold tracking-wider">
                        Grafik Penjualan
                    </h6>
                    <h2 class="text-gray-800 text-lg font-black tracking-tight">
                        Trend Penjualan & Transaksi
                    </h2>
                </div>
            </div>
        </div>
        <div class="p-6 flex-auto">
            <!-- Chart -->
            <div class="relative h-350-px">
                <canvas id="line-chart"></canvas>
            </div>
        </div>
    </div>
</template>
<script>
import Chart from "chart.js";

export default {
    props: {
        profit_line_chart: Object,
    },
    mounted: function () {
        this.$nextTick(function () {
            var config = {
                type: "line",
                data: {
                    labels: this.profit_line_chart.months,
                    datasets: [
                        {
                            label: "Total Penjualan per Jam (Rp)",
                            backgroundColor: "#fbc02d",
                            borderColor: "#fbc02d",
                            data: this.profit_line_chart.current_year,
                            fill: false,
                        },
                        {
                            label: "Total Transaksi per Jam",
                            fill: false,
                            backgroundColor: "#42b992",
                            borderColor: "#42b992",
                            data: this.profit_line_chart.last_year,
                        },
                    ],
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    title: {
                        display: false,
                    },
                    legend: {
                        labels: {
                            fontColor: "rgba(15, 23, 42, 0.6)",
                            fontFamily: "'Inter', sans-serif",
                            boxWidth: 12,
                        },
                        align: "end",
                        position: "top",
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
                    scales: {
                        xAxes: [
                            {
                                ticks: {
                                    fontColor: "rgba(15, 23, 42, 0.6)",
                                    fontFamily: "'Inter', sans-serif",
                                },
                                display: true,
                                gridLines: {
                                    display: false,
                                    color: "rgba(0, 0, 0, 0.05)",
                                    zeroLineColor: "rgba(0, 0, 0, 0.05)",
                                },
                            },
                        ],
                        yAxes: [
                            {
                                ticks: {
                                    fontColor: "rgba(15, 23, 42, 0.6)",
                                    fontFamily: "'Inter', sans-serif",
                                },
                                display: true,
                                gridLines: {
                                    borderDash: [3],
                                    borderDashOffset: [3],
                                    drawBorder: false,
                                    color: "rgba(0, 0, 0, 0.05)",
                                    zeroLineColor: "rgba(0, 0, 0, 0.05)",
                                },
                            },
                        ],
                    },
                },
            };
            var ctx = document.getElementById("line-chart").getContext("2d");
            window.myLine = new Chart(ctx, config);
        });
    },
};
</script>
