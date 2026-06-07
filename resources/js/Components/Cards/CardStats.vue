<template>
  <div
    class="relative flex flex-col min-w-0 break-words bg-white rounded-2xl mb-6 xl:mb-0 shadow-sm border border-slate-100/80 transition-all duration-300 hover:-translate-y-1 hover:shadow-md"
  >
    <div class="flex-auto p-5">
      <div class="flex flex-wrap items-center">
        <div class="relative w-full pr-4 max-w-full flex-grow flex-1">
          <h5 class="text-slate-400 uppercase font-semibold text-xs tracking-wider">
            {{ statSubtitle }}
          </h5>
          <span class="font-extrabold text-2xl text-slate-800 mt-1 block">
            {{ statTitle }}
          </span>
        </div>
        <div class="relative w-auto pl-4 flex-initial">
          <div
            class="text-white p-3 text-center inline-flex items-center justify-center w-12 h-12 rounded-xl shadow-sm"
            :class="[statIconColor]"
          >
            <i :class="[statIconName] + ' text-lg'"></i>
          </div>
        </div>
      </div>
      <p class="text-xs text-slate-400 mt-4 flex items-center">
        <span class="mr-2 font-medium flex items-center px-1.5 py-0.5 rounded-md" :class="[statPercentColor, statArrow === 'up' ? 'bg-emerald-50' : 'bg-red-50']">
          <i
            class="mr-1 text-xs"
            :class="[
              statArrow === 'up' ? `fas fa-arrow-up` : `fas fa-arrow-down`,
            ]"
          ></i>
          {{ statPercent }}%
        </span>
        <span class="whitespace-nowrap">{{ statDescripiron }}</span>
      </p>
    </div>
  </div>
</template>
<script>
export default {
  name: "card-stats",
  props: {
    statSubtitle: {
      type: String,
      default: "Traffic",
    },
    statTitle: {
      type: String,
      default: "350,897",
    },
    statArrow: {
      default: "up",
      validator: function (value) {
        // The value must match one of these strings
        return ["up", "down"].indexOf(value) !== -1;
      },
    },
    statPercent: {
      type: String,
      default: "3.48",
    },
    // can be any of the text color utilities
    // from tailwindcss
    statPercentColor: {
      type: String,
      default: "text-emerald-500",
    },
    statDescripiron: {
      type: String,
      default: "Since last month",
    },
    statIconName: {
      type: String,
      default: "far fa-chart-bar",
    },
    // can be any of the background color utilities
    // from tailwindcss
    statIconColor: {
      type: String,
      default: "bg-red-500",
    },
  },
};
</script>
