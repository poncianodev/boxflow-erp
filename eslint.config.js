import eslintConfigPrettier from "eslint-config-prettier";
import js from "@eslint/js";
import globals from "globals";
import pluginVue from "eslint-plugin-vue";

export default [
    {
        ignores: ["node_modules/**", "public/build/**", "vendor/**"],
    },
    js.configs.recommended,
    ...pluginVue.configs["flat/recommended"],
    {
        files: ["resources/js/**/*.{js,vue}"],
        languageOptions: {
            globals: globals.browser,
        },
    },
    {
        files: ["vite.config.js", "eslint.config.js"],
        languageOptions: {
            globals: globals.node,
        },
    },
    eslintConfigPrettier,
];
