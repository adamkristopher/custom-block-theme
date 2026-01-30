const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const path = require( 'path' );
const glob = require( 'glob' );

// Find all block index.js files.
const blockEntries = glob.sync( './blocks/*/index.js' ).reduce( ( entries, file ) => {
	const name = path.dirname( file ).split( '/' ).pop();
	entries[ `blocks/${ name }/index` ] = path.resolve( process.cwd(), file );
	return entries;
}, {} );

module.exports = {
	...defaultConfig,
	entry: {
		...blockEntries,
		main: path.resolve( process.cwd(), 'src/js/main.js' ),
	},
	output: {
		...defaultConfig.output,
		path: path.resolve( process.cwd(), 'build' ),
	},
};
