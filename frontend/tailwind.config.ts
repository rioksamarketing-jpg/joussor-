import type { Config } from "tailwindcss";

const config: Config = {
  content: ["./app/**/*.{ts,tsx}", "./components/**/*.{ts,tsx}", "./lib/**/*.{ts,tsx}", "./store/**/*.{ts,tsx}"],
  theme: {
    extend: {
      colors: {
        primary: "#00236F",
        "primary-container": "#1E3A8A",
        secondary: "#006C49",
        "secondary-bright": "#10B981",
        background: "#F7F9FB",
        surface: "#FFFFFF",
        muted: "#444651",
        border: "#E2E8F0",
        error: "#BA1A1A"
      },
      fontFamily: {
        sans: ["IBM Plex Sans Arabic", "Tahoma", "Arial", "sans-serif"]
      },
      borderRadius: {
        card: "0.75rem"
      }
    }
  },
  plugins: []
};

export default config;
