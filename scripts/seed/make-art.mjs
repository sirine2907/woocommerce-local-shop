// Draws the demo product pictures (bottle on transparent, bottle on a tinted square).
// Run: npm install && node make-art.mjs   (needs sharp)
import sharp from 'sharp';
import { mkdirSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = dirname( fileURLToPath( import.meta.url ) );
const out = join( here, 'images' );
mkdirSync( out, { recursive: true } );

const RED = '#e8421e';

// name, slug, shape, background tint, glass colour, cap colour
export const products = [
	[ 'Acne Serum', 'acne-serum', 'dropper', '#dcecdf', '#cfe6d6', '#f3f8f4' ],
	[ 'Anti-Aging Serum', 'anti-aging-serum', 'dropper', '#e5e1f5', '#d3cbef', '#f4f2fb' ],
	[ 'Pigment Serum', 'pigment-serum', 'dropper', '#f9e7bf', '#f0b93a', '#f8d57c' ],
	[ 'Hyaluronic Acid Serum', 'hyaluronic-acid-serum', 'dropper', '#f8dccf', '#f2c5af', '#fbeae0' ],
	[ 'Calming Serum', 'calming-serum', 'dropper', '#d7eaf1', '#bfe0ec', '#eef6f9' ],
	[ 'Vitamin C Serum', 'vitamin-c-serum', 'dropper', '#fde2c9', '#f5a653', '#f9c487' ],
	[ 'Gentle Cleanser', 'gentle-cleanser', 'pump', '#e8ebd6', '#d3dabb', '#f1f3e6' ],
	[ 'Night Cream', 'night-cream', 'jar', '#ecdcd8', '#dfc0b9', '#f6ebe8' ],
];

const label = ( name, x, y, w, h ) => {
	const lines = name.toUpperCase().split( ' ' );
	const text = lines
		.map( ( l, i ) => `<text x="${ x + 24 }" y="${ y + 56 + i * 30 }" font-family="Arial, Helvetica, sans-serif" font-weight="700" font-size="24" letter-spacing="1.5" fill="${ RED }">${ l }</text>` )
		.join( '' );
	const bars = [ 0, 1, 2, 3, 4 ].slice( 0, lines.length > 2 ? 3 : 5 )
		.map( ( i ) => `<rect x="${ x + 24 }" y="${ y + 56 + ( lines.length - 1 ) * 30 + 34 + i * 22 }" width="${ i % 2 ? w * 0.5 : w * 0.7 }" height="6" rx="3" fill="${ RED }" opacity="0.55"/>` )
		.join( '' );
	return `<rect x="${ x }" y="${ y }" width="${ w }" height="${ h }" rx="10" fill="#fff" opacity="0.55"/>${ text }${ bars }`;
};

const defs = ( glass ) => `
<defs>
	<linearGradient id="glass" gradientUnits="userSpaceOnUse" x1="200" x2="600" y1="0" y2="0">
		<stop offset="0" stop-color="${ glass }"/>
		<stop offset="0.3" stop-color="#ffffff" stop-opacity="0.6"/>
		<stop offset="0.55" stop-color="${ glass }"/>
		<stop offset="1" stop-color="${ glass }"/>
	</linearGradient>
	<radialGradient id="shadow" cx="0.5" cy="0.5" r="0.5">
		<stop offset="0" stop-color="#000" stop-opacity="0.22"/>
		<stop offset="1" stop-color="#000" stop-opacity="0"/>
	</radialGradient>
</defs>`;

const shapes = {
	dropper: ( name, glass, cap ) => `
		<ellipse cx="400" cy="905" rx="230" ry="26" fill="url(#shadow)"/>
		<rect x="355" y="120" width="90" height="190" rx="45" fill="${ cap }"/>
		<rect x="325" y="290" width="150" height="90" rx="10" fill="${ cap }"/>
		<rect x="325" y="290" width="150" height="90" rx="10" fill="#000" opacity="0.06"/>
		<rect x="345" y="370" width="110" height="60" fill="url(#glass)"/>
		<path d="M345 420 Q250 440 250 520 L250 860 Q250 900 290 900 L510 900 Q550 900 550 860 L550 520 Q550 440 455 420 Z" fill="url(#glass)"/>
		${ label( name, 290, 570, 220, 230 ) }`,
	pump: ( name, glass, cap ) => `
		<ellipse cx="400" cy="905" rx="220" ry="26" fill="url(#shadow)"/>
		<rect x="355" y="230" width="90" height="120" rx="14" fill="${ cap }"/>
		<path d="M440 250 L560 262 Q580 266 580 284 L580 292 L440 292 Z" fill="${ cap }"/>
		<rect x="365" y="340" width="70" height="70" fill="url(#glass)"/>
		<path d="M365 400 Q270 420 270 500 L270 860 Q270 900 310 900 L490 900 Q530 900 530 860 L530 500 Q530 420 435 400 Z" fill="url(#glass)"/>
		${ label( name, 305, 560, 190, 230 ) }`,
	jar: ( name, glass, cap ) => `
		<ellipse cx="400" cy="890" rx="280" ry="26" fill="url(#shadow)"/>
		<rect x="195" y="470" width="410" height="120" rx="26" fill="${ cap }"/>
		<rect x="195" y="470" width="410" height="120" rx="26" fill="#000" opacity="0.05"/>
		<path d="M210 590 L590 590 L590 830 Q590 880 540 880 L260 880 Q210 880 210 830 Z" fill="url(#glass)"/>
		${ label( name, 260, 625, 280, 200 ) }`,
};

const svg = ( shape, name, glass, cap, bg ) => `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 1000" width="800" height="1000">
	${ defs( glass ) }
	${ bg ? `<rect width="800" height="1000" fill="${ bg }"/><circle cx="400" cy="470" r="330" fill="#fff" opacity="0.35"/>` : '' }
	${ shapes[ shape ]( name, glass, cap ) }
</svg>`;

for ( const [ name, slug, shape, tint, glass, cap ] of products ) {
	const bottle = svg( shape, name, glass, cap, null );
	const scene = svg( shape, name, glass, cap, tint );
	writeFileSync( join( out, `${ slug }.svg` ), bottle );
	await sharp( Buffer.from( bottle ) ).png( { compressionLevel: 9 } ).toFile( join( out, `${ slug }.png` ) );
	await sharp( Buffer.from( scene ) ).jpeg( { quality: 86 } ).toFile( join( out, `${ slug }-scene.jpg` ) );
	console.log( 'drew', slug );
}
