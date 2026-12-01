import { defineConfig } from 'vitest/config';

export default defineConfig( {
	test: {
		// Unit tests sit beside the code they test, or in tests/js. Playwright's
		// *.spec.js files in tests/e2e are not unit tests, so they're left out.
		include: [
			'src/**/*.test.{js,jsx,mjs}',
			'tests/js/**/*.test.{js,jsx,mjs}',
		],
		environment: 'node',
		globals: false,
		restoreMocks: true,
	},
} );
