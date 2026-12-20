/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",
    "./includes/**/*.php",
    "./config/**/*.php",
    "./assets/js/**/*.js"
  ],
  safelist: [
    "bg-teal-100", "text-teal-900", "border-teal-300", "bg-teal-500", "animate-pulse",
    "bg-white/15", "text-white", "border-white/25", "bg-amber-300", "bg-sky-300",
    "bg-emerald-100", "text-emerald-800", "border-emerald-200",
    "bg-sky-100", "text-sky-800", "border-sky-200",
    "bg-rose-100", "text-rose-800", "border-rose-200",
    "bg-amber-100", "text-amber-800", "border-amber-200",
    "bg-sky-50", "text-clinicBlue", "bg-teal-50", "text-clinicTeal", "bg-amber-50", "text-amber-800", "bg-rose-50", "text-clinicCoral"
  ],
  theme: {
    extend: {
      colors: {
        clinicBlue: {
          DEFAULT: "#0C4A6E",
          light: "#0369A1",
          dark: "#082F49",
          soft: "#F0F9FF"
        },
        clinicTeal: {
          DEFAULT: "#0F766E",
          light: "#14B8A6",
          soft: "#F0FDFA"
        },
        clinicCoral: {
          DEFAULT: "#C2410C",
          dark: "#9A3412",
          soft: "#FFF7ED"
        },
        charcoal: "#0F172A"
      }
    }
  },
  plugins: []
};
