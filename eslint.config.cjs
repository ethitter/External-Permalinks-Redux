const defaultConfig = require( '@wordpress/scripts/config/eslint.config.cjs' );

module.exports = [
	...defaultConfig,
	{
		ignores: [ 'assets/build/**' ],
	},
	{
		rules: {
			// WordPress provides the `@wordpress/*` packages at runtime, so
			// they are deliberately not installed.
			'import/no-unresolved': [ 'error', { ignore: [ '^@wordpress/' ] } ],
			'import/no-extraneous-dependencies': 'off',
		},
	},
];
