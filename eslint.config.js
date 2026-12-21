import betterTailwind from 'eslint-plugin-better-tailwindcss'
import globals from 'globals'
import js from '@eslint/js'
import pluginVue from 'eslint-plugin-vue'
import tsParser from '@typescript-eslint/parser'
import tsPlugin from '@typescript-eslint/eslint-plugin'

export default [
	/*
	 * Generated or built files, none of them hand-written. Wayfinder rewrites routes/,
	 * actions/ and wayfinder/ on every build, so no fix applied there would survive, and
	 * linting them buries the real findings.
	 */
	{
		ignores: [
			'vendor/**',
			'public/**',
			'node_modules/**',
			'bootstrap/ssr/**',
			'resources/js/routes/**',
			'resources/js/actions/**',
			'resources/js/wayfinder/**',
		],
	},
	js.configs.recommended,
	...pluginVue.configs['flat/essential'],
	{
		// `<script setup lang="ts">` only. vue-eslint-parser stays the top-level parser.
		files: [
			'*.vue', '**/*.vue'
		],
		languageOptions: { parserOptions: { parser: tsParser, } },
	},
	{
		languageOptions: {
			ecmaVersion: 'latest',
			sourceType: 'module',
			globals: {
				...globals.browser,
				...globals.es2021,
				route: 'readonly',
			},
		},
		settings: {
			'better-tailwindcss': {
				// Tailwind v4 reads the theme from the stylesheet, not a JS config.
				entryPoint: 'resources/css/app.css',
			},
		},
		plugins: { 'better-tailwindcss': betterTailwind },
		rules: {
			indent: [
				'error', 'tab', { SwitchCase: 1 }
			],
			'linebreak-style': [
				'error', 'unix'
			],
			quotes: [
				'error', 'single', { allowTemplateLiterals: true }
			],
			semi: [
				'error', 'never'
			],
			'object-curly-spacing': [
				'error', 'always'
			],
			'object-curly-newline': [
				'error',
				{
					ObjectExpression: { multiline: true },
					ObjectPattern: { minProperties: 2 },
					ImportDeclaration: {
						multiline: true,
						minProperties: 2,
						consistent: true,
					},
				},
			],
			'object-property-newline': [
				'error', { allowAllPropertiesOnSameLine: false }
			],
			'array-bracket-newline': [
				'error',
				{
					multiline: true,
					minItems: 2,
				},
			],
			'array-bracket-spacing': [
				'error', 'always'
			],
			'block-spacing': 'error',
			'no-multi-spaces': 'error',
			'no-multiple-empty-lines': [
				'error',
				{
					max: 1,
					maxEOF: 0,
				},
			],
			'lines-between-class-members': [
				'error', 'always'
			],
			'no-unused-vars': [
				'error',
				{
					argsIgnorePattern: '^_',
					varsIgnorePattern: '^_',
					caughtErrorsIgnorePattern: '^_',
				},
			],
			'sort-imports': [
				'error',
				{
					ignoreCase: false,
					ignoreDeclarationSort: false,
					ignoreMemberSort: false,
					memberSyntaxSortOrder: [
						'none', 'all', 'multiple', 'single'
					],
					allowSeparatedGroups: false,
				},
			],
			'vue/multi-word-component-names': [ 'off' ],
			'vue/order-in-components': 'error',
			'vue/attributes-order': 'error',
			'vue/new-line-between-multi-line-property': 'error',
			'vue/max-attributes-per-line': [
				'error',
				{
					singleline: { max: 1 },
					multiline: { max: 1 },
				},
			],
			'vue/first-attribute-linebreak': [
				'error',
				{
					singleline: 'beside',
					multiline: 'beside',
				},
			],
			'vue/no-spaces-around-equal-signs-in-attribute': 'error',
			'vue/html-closing-bracket-newline': [
				'error',
				{
					singleline: 'never',
					multiline: 'always',
				},
			],
			'vue/no-v-for-template-key': 'off',
			'better-tailwindcss/no-unknown-classes': [
				'error',
				{
					ignore: [
						// PrimeVue injects its component classes (p-button, p-button-secondary)
						// at runtime, so they never appear in the CSS entry point. Match `p-` +
						// a letter to skip them while still checking padding utilities (p-2).
						'p-[a-z][a-z0-9-]*',
						// FontAwesome renders these itself.
						'svg-inline--fa',
						'fa-[a-z0-9-]+',
						// Declared as bare selectors in app.css. The plugin registers Tailwind
						// utilities from the entry point, not plain CSS rules.
						'card',
						// Add project-specific bare selectors below, each with a reason.
					],
					detectComponentClasses: true,
				},
			],
		},
	},
	{
		files: [
			'**/*.ts', '**/*.tsx'
		],
		languageOptions: { parser: tsParser, },
		plugins: { '@typescript-eslint': tsPlugin, },
		rules: {
			// The base rule misreads TypeScript type-annotation params as unused; defer
			// to the type-aware rule.
			'no-unused-vars': 'off',
			'@typescript-eslint/no-unused-vars': [
				'error',
				{
					argsIgnorePattern: '^_',
					varsIgnorePattern: '^_',
					caughtErrorsIgnorePattern: '^_',
				},
			],
		},
	},
	{
		// The same swap for single-file components. No parser here: .vue files need
		// vue-eslint-parser at the top level, which the .vue block above already sets.
		files: [
			'*.vue', '**/*.vue'
		],
		plugins: { '@typescript-eslint': tsPlugin, },
		rules: {
			'no-unused-vars': 'off',
			'@typescript-eslint/no-unused-vars': [
				'error',
				{
					argsIgnorePattern: '^_',
					varsIgnorePattern: '^_',
					caughtErrorsIgnorePattern: '^_',
				},
			],
		},
	},
	{
		/*
		 * The public area is styled from its own stylesheet, so its classes resolve against
		 * public.css. app.css carries the admin shell and knows nothing of the public theme.
		 */
		files: [
			'resources/js/Components/Public/**/*.vue',
			'resources/js/Layouts/Public/**/*.vue',
			'resources/js/Pages/Public/**/*.vue',
		],
		settings: { 'better-tailwindcss': { entryPoint: 'resources/css/public.css' } },
	},
]
