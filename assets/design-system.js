/*
 * TimeBill website design system (see design.md).
 * ChatGPT-style monochrome tokens, exposed to Tailwind through CSS variables
 * defined in assets/design-system.css, so light and dark themes switch automatically.
 * Legacy Material color names stay mapped to the new tokens so existing classes keep working.
 */
(function () {
  const v = (name) => `rgb(var(--tb-${name}) / <alpha-value>)`;
  const tokens = {
    primary: v("primary"),
    "on-primary": v("on-primary"),
    canvas: v("canvas"),
    surface: v("surface"),
    secondary: v("secondary"),
    ink: v("ink"),
    "ink-secondary": v("ink-secondary"),
    border: v("border"),
    info: v("info"),
    success: v("success"),
    danger: v("danger"),
    warning: v("warning")
  };
  const legacy = {
    background: v("canvas"),
    "on-background": v("ink"),
    "surface-bright": v("surface"),
    "surface-dim": v("secondary"),
    "surface-tint": v("ink"),
    "surface-variant": v("secondary"),
    "surface-container-lowest": v("surface"),
    "surface-container-low": v("canvas"),
    "surface-container": v("secondary"),
    "surface-container-high": v("secondary"),
    "surface-container-highest": v("secondary"),
    "on-surface": v("ink"),
    "on-surface-variant": v("ink-secondary"),
    "inverse-surface": v("ink"),
    "inverse-on-surface": v("canvas"),
    "inverse-primary": v("on-primary"),
    outline: v("ink-secondary"),
    "outline-variant": v("border"),
    "primary-container": v("primary"),
    "on-primary-container": v("on-primary"),
    "primary-fixed": v("secondary"),
    "primary-fixed-dim": v("ink"),
    "on-primary-fixed": v("ink"),
    "on-primary-fixed-variant": v("ink-secondary"),
    "on-secondary": v("on-primary"),
    "secondary-container": v("secondary"),
    "on-secondary-container": v("ink"),
    "secondary-fixed": v("secondary"),
    "secondary-fixed-dim": v("border"),
    "on-secondary-fixed": v("ink"),
    "on-secondary-fixed-variant": v("ink-secondary"),
    tertiary: v("ink"),
    "on-tertiary": v("on-primary"),
    "tertiary-container": v("primary"),
    "on-tertiary-container": v("on-primary"),
    "tertiary-fixed": v("secondary"),
    "tertiary-fixed-dim": v("border"),
    "on-tertiary-fixed": v("ink"),
    "on-tertiary-fixed-variant": v("ink-secondary"),
    error: v("danger"),
    "on-error": "#ffffff",
    "error-container": v("danger-soft"),
    "on-error-container": v("danger")
  };
  // "secondary" in the old palette was an accent; in the new system it is the soft grey.
  // Accent usages (borders, rings, strokes) are re-pointed to ink in the CSS layer.
  const system = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif';
  const font = system.split(",").map((f) => f.trim().replace(/"/g, ""));
  window.tailwind = window.tailwind || {};
  tailwind.config = {
    darkMode: "media",
    theme: {
      extend: {
        colors: Object.assign({}, legacy, tokens),
        borderRadius: {
          DEFAULT: "6px",
          sm: "4px",
          md: "8px",
          lg: "10px",
          xl: "12px",
          "2xl": "16px",
          "3xl": "16px",
          "4xl": "24px",
          full: "9999px"
        },
        spacing: {
          "section-gap": "64px",
          unit: "8px",
          "stack-sm": "8px",
          "stack-md": "16px",
          "stack-lg": "32px",
          "container-margin": "16px",
          gutter: "16px"
        },
        boxShadow: {
          sm: "none",
          DEFAULT: "none",
          md: "none",
          lg: "0 4px 16px rgb(0 0 0 / 0.04)",
          xl: "0 4px 16px rgb(0 0 0 / 0.04)",
          "2xl": "0 8px 24px rgb(0 0 0 / 0.06)"
        },
        fontFamily: {
          sans: font,
          "display-lg": font,
          "display-lg-mobile": font,
          "headline-lg": font,
          "headline-md": font,
          "body-lg": font,
          "body-md": font,
          "label-md": font,
          "label-sm": font
        },
        fontSize: {
          "display-lg": ["40px", { lineHeight: "48px", letterSpacing: "-0.8px", fontWeight: "500" }],
          "display-lg-mobile": ["32px", { lineHeight: "40px", letterSpacing: "-0.8px", fontWeight: "500" }],
          "headline-lg": ["24px", { lineHeight: "32px", fontWeight: "400" }],
          "headline-md": ["20px", { lineHeight: "28px", fontWeight: "600" }],
          "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }],
          "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
          "label-md": ["14px", { lineHeight: "20px", fontWeight: "600" }],
          "label-sm": ["12px", { lineHeight: "16px", fontWeight: "500" }]
        },
        transitionDuration: { DEFAULT: "200ms" }
      }
    }
  };
})();
