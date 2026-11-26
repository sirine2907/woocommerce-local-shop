<?php
/**
 * Demo data for local development ONLY: languages, skincare products in French and Arabic,
 * sample reviews, pages, menus and delivery zones.
 *
 * Run from the WordPress folder (Polylang and shop-extras must be active):
 *   php ../wp-cli.phar eval-file ../../scripts/seed/seed-demo.php
 *
 * Safe to run twice, things that already exist are skipped.
 * Never run this on the live shop.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'pll_set_post_language' ) ) {
	WP_CLI::error( 'Activate Polylang first: php ../wp-cli.phar plugin install polylang --activate' );
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$images_dir = __DIR__ . '/images/';

// ---------------------------------------------------------------------------
// Languages: French is the default (no prefix in the URL), Arabic lives under /ar/ and reads right to left.
// ---------------------------------------------------------------------------
$existing_langs = pll_languages_list();
if ( ! in_array( 'fr', $existing_langs, true ) ) {
	PLL()->model->languages->add(
		array(
			'locale'     => 'fr_FR',
			'slug'       => 'fr',
			'term_group' => 0,
		)
	);
	WP_CLI::log( 'added  language fr' );
}
if ( ! in_array( 'ar', $existing_langs, true ) ) {
	PLL()->model->languages->add(
		array(
			'locale'     => 'ar',
			'slug'       => 'ar',
			'rtl'        => true,
			'term_group' => 1,
		)
	);
	WP_CLI::log( 'added  language ar' );
}

PLL()->options->set( 'default_lang', 'fr' );
PLL()->options->set( 'hide_default', true );   // French pages have no /fr/ in the address.
PLL()->options->set( 'force_lang', 1 );        // The language comes from the first folder (/ar/).
PLL()->options->set( 'rewrite', true );        // /ar/ instead of /language/ar/.
PLL()->options->set( 'browser', false );       // Do not guess the language from the browser.
PLL()->options->set( 'media_support', false ); // Pictures are shared by both languages.
PLL()->options->set( 'sync', array( 'taxonomies', 'post_meta', '_thumbnail_id', 'menu_order', 'comment_status' ) );
PLL()->options->save();

// Anything created before Polylang (WooCommerce pages, sample post) becomes French.
PLL()->model->set_language_in_mass( 'fr' );
update_option( 'WPLANG', 'fr_FR' );

/**
 * Add a picture from the seed folder to the media library.
 *
 * @param string $file    Full path of the file.
 * @param int    $post_id Product the picture belongs to.
 * @return int Attachment ID, or 0 on failure.
 */
function seed_attach( $file, $post_id ) {
	$tmp = wp_tempnam( $file );
	copy( $file, $tmp );

	$id = media_handle_sideload(
		array(
			'name'     => basename( $file ),
			'tmp_name' => $tmp,
		),
		$post_id
	);

	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		WP_CLI::warning( basename( $file ) . ': ' . $id->get_error_message() );
		return 0;
	}

	return (int) $id;
}

/**
 * Get or create a term in French and in Arabic, linked as translations.
 *
 * @param string $taxonomy Taxonomy.
 * @param string $fr       French name.
 * @param string $ar       Arabic name.
 * @return array{fr:int,ar:int}
 */
function seed_term( $taxonomy, $fr, $ar ) {
	$ids  = array();
	$slug = sanitize_title( $fr );
	foreach ( array(
		'fr' => array( $fr, $slug ),
		'ar' => array( $ar, $slug . '-ar' ),
	) as $lang => $term ) {
		$found = get_term_by( 'slug', $term[1], $taxonomy );
		if ( $found ) {
			$ids[ $lang ] = (int) $found->term_id;
			continue;
		}
		$made = wp_insert_term( $term[0], $taxonomy, array( 'slug' => $term[1] ) );
		if ( is_wp_error( $made ) ) {
			WP_CLI::error( $taxonomy . ' ' . $term[0] . ': ' . $made->get_error_message() );
		}
		$ids[ $lang ] = (int) $made['term_id'];
		pll_set_term_language( $ids[ $lang ], $lang );
	}
	pll_save_term_translations( $ids );
	return $ids;
}

/**
 * Get or create a page in French and in Arabic, linked as translations.
 *
 * @param string $slug    French slug (the Arabic one gets "-ar").
 * @param array  $titles  Titles, 'fr' and 'ar'.
 * @param array  $content Content, 'fr' and 'ar'.
 * @return array{fr:int,ar:int}
 */
function seed_page( $slug, $titles, $content ) {
	$ids = array();
	foreach ( array( 'fr', 'ar' ) as $lang ) {
		$lang_slug = 'fr' === $lang ? $slug : $slug . '-ar';
		$found     = get_page_by_path( $lang_slug );
		if ( $found ) {
			$ids[ $lang ] = (int) $found->ID;
			continue;
		}
		$ids[ $lang ] = (int) wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $titles[ $lang ],
				'post_name'    => $lang_slug,
				'post_content' => $content[ $lang ],
			)
		);
		pll_set_post_language( $ids[ $lang ], $lang );
		WP_CLI::log( 'added  page ' . $lang_slug );
	}
	pll_save_post_translations( $ids );
	return $ids;
}

// ---------------------------------------------------------------------------
// Categories and tags.
// ---------------------------------------------------------------------------
$cats = array(
	'serums'       => seed_term( 'product_cat', 'Sérums', 'سيروم' ),
	'cleansers'    => seed_term( 'product_cat', 'Nettoyants', 'منظّفات' ),
	'moisturisers' => seed_term( 'product_cat', 'Hydratants', 'مرطّبات' ),
);

$tag_names = array(
	'purifying'   => array( 'Purifiant', 'منقٍّ' ),
	'balancing'   => array( 'Équilibrant', 'موازن' ),
	'clarifying'  => array( 'Clarifiant', 'مصفٍّ' ),
	'firming'     => array( 'Raffermissant', 'مشدّ' ),
	'smoothing'   => array( 'Lissant', 'منعّم' ),
	'renewing'    => array( 'Régénérant', 'مجدّد' ),
	'brightening' => array( 'Éclat', 'إشراقة' ),
	'evening'     => array( 'Unifiant', 'موحّد للّون' ),
	'glow'        => array( 'Lumineux', 'توهّج' ),
	'hydrating'   => array( 'Hydratant', 'مرطّب' ),
	'plumping'    => array( 'Repulpant', 'ممتلئ' ),
	'protecting'  => array( 'Protecteur', 'واقٍ' ),
	'cleansing'   => array( 'Nettoyant', 'منظّف' ),
	'soothing'    => array( 'Apaisant', 'مهدّئ' ),
	'nourishing'  => array( 'Nourrissant', 'مغذٍّ' ),
	'repairing'   => array( 'Réparateur', 'مرمّم' ),
);
$tags      = array();
foreach ( $tag_names as $tag_key => $names ) {
	$tags[ $tag_key ] = seed_term( 'product_tag', $names[0], $names[1] );
}

// ---------------------------------------------------------------------------
// Products. 'key' names the picture files in images/, prices are in TND.
// ---------------------------------------------------------------------------
$products = array(
	array(
		'key'   => 'acne-serum',
		'slug'  => 'serum-anti-imperfections',
		'price' => '38',
		'cat'   => 'serums',
		'tint'  => '#dcecdf',
		'sales' => 180,
		'tags'  => array( 'purifying', 'balancing', 'clarifying' ),
		'fr'    => array(
			'name'     => 'Sérum anti-imperfections',
			'short'    => 'Un sérum léger et sans huile, à l’acide salicylique et au zinc, qui réduit les boutons sans dessécher la peau.',
			'long'     => 'Pensé pour les peaux grasses et à imperfections. L’acide salicylique désincruste les pores, le zinc et le thé vert apaisent les rougeurs autour des boutons.',
			'benefits' => "Réduit et prévient les boutons\nMatifie la peau\nApaise les rougeurs",
			'how'      => 'Appliquez 3 à 4 gouttes sur peau propre, matin et soir. Terminez par une crème hydratante et, le matin, une protection solaire.',
			'ing'      => "Acide salicylique 2 %\nZinc PCA\nExtrait de thé vert",
		),
		'ar'    => array(
			'name'     => 'سيروم مضاد لحب الشباب',
			'short'    => 'سيروم خفيف وخالٍ من الزيوت بحمض الساليسيليك والزنك، يقلّل الحبوب دون أن يجفّف البشرة.',
			'long'     => 'مخصّص للبشرة الدهنية والمعرّضة للحبوب. ينظّف حمض الساليسيليك المسام بعمق، بينما يهدّئ الزنك والشاي الأخضر الاحمرار حول الحبوب.',
			'benefits' => "يقلّل الحبوب ويمنع ظهورها\nيضبط لمعان البشرة\nيهدّئ الاحمرار",
			'how'      => 'ضع 3 إلى 4 قطرات على بشرة نظيفة صباحًا ومساءً، ثم استعمل كريمًا مرطّبًا، وواقيًا من الشمس في الصباح.',
			'ing'      => "حمض الساليسيليك 2٪\nزنك PCA\nمستخلص الشاي الأخضر",
		),
	),
	array(
		'key'   => 'anti-aging-serum',
		'slug'  => 'serum-anti-age',
		'price' => '52',
		'cat'   => 'serums',
		'tint'  => '#e5e1f5',
		'sales' => 170,
		'tags'  => array( 'firming', 'smoothing', 'renewing' ),
		'fr'    => array(
			'name'     => 'Sérum anti-âge',
			'short'    => 'Peptides et bakuchiol raffermissent et lissent l’aspect des ridules, une alternative douce au rétinol.',
			'long'     => 'Un sérum de nuit pour les peaux qui manquent de rebond. Le bakuchiol renouvelle la surface de la peau sans l’irritation du rétinol.',
			'benefits' => "Atténue les ridules\nAméliore la fermeté\nAssez doux pour les peaux sensibles",
			'how'      => 'Appliquez 4 gouttes le soir sur peau propre, cou compris. La première semaine, un soir sur deux.',
			'ing'      => "Bakuchiol\nPeptides de cuivre\nSqualane",
		),
		'ar'    => array(
			'name'     => 'سيروم مضاد للشيخوخة',
			'short'    => 'الببتيدات والباكوتشيول تشدّ البشرة وتخفّف مظهر الخطوط الرفيعة، بديل لطيف عن الريتينول.',
			'long'     => 'سيروم ليلي للبشرة التي فقدت مرونتها. يجدّد الباكوتشيول سطح البشرة دون تهيّج الريتينول.',
			'benefits' => "يخفّف الخطوط الرفيعة\nيحسّن تماسك البشرة\nلطيف على البشرة الحساسة",
			'how'      => 'ضع 4 قطرات مساءً على بشرة نظيفة مع الرقبة. في الأسبوع الأول استعمله ليلة بعد ليلة.',
			'ing'      => "باكوتشيول\nببتيدات النحاس\nسكوالان",
		),
	),
	array(
		'key'   => 'pigment-serum',
		'slug'  => 'serum-anti-taches',
		'price' => '56',
		'cat'   => 'serums',
		'tint'  => '#f9e7bf',
		'sales' => 160,
		'tags'  => array( 'brightening', 'evening', 'glow' ),
		'fr'    => array(
			'name'     => 'Sérum anti-taches',
			'short'    => 'Niacinamide et réglisse estompent les taches et unifient le teint, jour après jour.',
			'long'     => 'Cible les taches solaires, les marques laissées par les boutons et le teint irrégulier. Les résultats apparaissent après quatre à six semaines d’utilisation régulière.',
			'benefits' => "Estompe les taches brunes\nUnifie le teint\nDonne un éclat visible",
			'how'      => 'Matin et soir, 3 gouttes sur peau propre. Toujours terminer par une protection solaire le matin.',
			'ing'      => "Niacinamide 5 %\nRacine de réglisse\nAcide tranexamique",
		),
		'ar'    => array(
			'name'     => 'سيروم مضاد للتصبّغات',
			'short'    => 'النياسيناميد وعرق السوس يخفّفان البقع الداكنة ويوحّدان لون البشرة يومًا بعد يوم.',
			'long'     => 'يستهدف بقع الشمس وآثار الحبوب وعدم توحّد اللون. تظهر النتائج بعد أربعة إلى ستة أسابيع من الاستعمال المنتظم.',
			'benefits' => "يخفّف البقع الداكنة\nيوحّد لون البشرة\nيمنح إشراقة واضحة",
			'how'      => 'صباحًا ومساءً، 3 قطرات على بشرة نظيفة. اختم دائمًا بواقٍ من الشمس في الصباح.',
			'ing'      => "نياسيناميد 5٪\nجذور عرق السوس\nحمض الترانيكساميك",
		),
	),
	array(
		'key'   => 'hyaluronic-acid-serum',
		'slug'  => 'serum-acide-hyaluronique',
		'price' => '49',
		'cat'   => 'serums',
		'tint'  => '#f8dccf',
		'sales' => 150,
		'tags'  => array( 'hydrating', 'plumping' ),
		'fr'    => array(
			'name'     => 'Sérum acide hyaluronique',
			'short'    => 'Trois poids d’acide hyaluronique attirent l’eau dans la peau pour un fini repulpé et rebondi.',
			'long'     => 'Le sérum des peaux sèches, tiraillées ou déshydratées. Appliquez-le sur peau humide pour qu’il retienne un maximum d’eau.',
			'benefits' => "Hydratation profonde et durable\nRepulpe la peau\nS’utilise sous le maquillage",
			'how'      => 'Pressez 3 à 4 gouttes sur peau humide, puis appliquez une crème hydratante.',
			'ing'      => "Acide hyaluronique à trois poids\nPanthénol\nJus de feuille d’aloe vera",
		),
		'ar'    => array(
			'name'     => 'سيروم حمض الهيالورونيك',
			'short'    => 'ثلاثة أوزان من حمض الهيالورونيك تجذب الماء إلى البشرة لتبدو ممتلئة ونضرة.',
			'long'     => 'السيروم المناسب للبشرة الجافة أو المشدودة أو المجفّفة. ضعه على بشرة رطبة ليحتفظ بأكبر قدر من الماء.',
			'benefits' => "ترطيب عميق يدوم\nيمنح البشرة امتلاءً\nيُستعمل تحت المكياج",
			'how'      => 'اضغط 3 إلى 4 قطرات على بشرة رطبة، ثم ضع كريمًا مرطّبًا.',
			'ing'      => "حمض الهيالورونيك بثلاثة أوزان\nبانثينول\nعصير أوراق الصبار",
		),
	),
	array(
		'key'      => 'calming-serum',
		'slug'     => 'serum-apaisant',
		'price'    => '54',
		'cat'      => 'serums',
		'tint'     => '#d7eaf1',
		'sales'    => 90,
		'tags'     => array( 'smoothing', 'hydrating', 'renewing' ),
		'featured' => true,
		'fr'       => array(
			'name'     => 'Sérum apaisant',
			'short'    => 'Comme une pause pour la peau stressée. Un concentré de lipides réparateurs qui aide la peau à se remettre des rougeurs et des tiraillements.',
			'long'     => 'Pour les jours où votre peau est sensible, tiraillée ou trop exfoliée. Les céramides et la centella reconstruisent la barrière cutanée pour qu’elle s’apaise et se répare.',
			'benefits' => "Apaise rougeurs et irritations\nRépare la barrière cutanée\nSans parfum",
			'how'      => 'Matin et soir, après le nettoyage. Réchauffez 3 gouttes entre vos paumes et pressez-les sur le visage et le cou.',
			'ing'      => "Céramides\nCentella asiatica\nExtrait d’avoine\nPanthénol",
		),
		'ar'       => array(
			'name'     => 'سيروم مهدّئ',
			'short'    => 'استراحة للبشرة المتوتّرة. تركيبة مركّزة من الدهون المرمّمة تساعد البشرة على التعافي من الاحمرار والشدّ.',
			'long'     => 'للأيام التي تكون فيها بشرتك حساسة أو مشدودة أو مُقشَّرة أكثر من اللازم. يعيد السيراميد والسنتيلا بناء حاجز البشرة لتهدأ وتتعافى.',
			'benefits' => "يهدّئ الاحمرار والتهيّج\nيرمّم حاجز البشرة\nخالٍ من العطور",
			'how'      => 'صباحًا ومساءً بعد التنظيف. دفّئ 3 قطرات بين كفّيك ثم اضغط بها على الوجه والرقبة.',
			'ing'      => "سيراميد\nسنتيلا آسياتيكا\nمستخلص الشوفان\nبانثينول",
		),
	),
	array(
		'key'   => 'vitamin-c-serum',
		'slug'  => 'serum-vitamine-c',
		'price' => '58',
		'cat'   => 'serums',
		'tint'  => '#fde2c9',
		'sales' => 80,
		'tags'  => array( 'brightening', 'protecting' ),
		'fr'    => array(
			'name'     => 'Sérum vitamine C',
			'short'    => 'Une vitamine C stable à 10 % qui illumine les teints ternes et protège la peau de la pollution du quotidien.',
			'long'     => 'Réveille les peaux fatiguées et ternes. Associez-le à une protection solaire le matin pour renforcer la protection.',
			'benefits' => "Illumine le teint terne\nProtection antioxydante\nStimule le collagène",
			'how'      => 'Le matin uniquement, 3 gouttes sur peau propre et sèche, avant la crème hydratante et la protection solaire.',
			'ing'      => "Glucoside d’ascorbyle 10 %\nAcide férulique\nVitamine E",
		),
		'ar'    => array(
			'name'     => 'سيروم فيتامين سي',
			'short'    => 'فيتامين سي مستقر بتركيز 10٪ ينير البشرة الباهتة ويحميها من التلوّث اليومي.',
			'long'     => 'يوقظ البشرة المتعبة والباهتة. استعمله مع واقٍ من الشمس في الصباح لتعزيز الحماية.',
			'benefits' => "ينير البشرة الباهتة\nحماية مضادة للأكسدة\nيحفّز الكولاجين",
			'how'      => 'في الصباح فقط، 3 قطرات على بشرة نظيفة وجافة، قبل المرطّب والواقي من الشمس.',
			'ing'      => "غلوكوزيد الأسكوربيل 10٪\nحمض الفيروليك\nفيتامين E",
		),
	),
	array(
		'key'   => 'gentle-cleanser',
		'slug'  => 'nettoyant-doux',
		'price' => '29',
		'cat'   => 'cleansers',
		'tint'  => '#e8ebd6',
		'sales' => 60,
		'tags'  => array( 'cleansing', 'soothing' ),
		'fr'    => array(
			'name'     => 'Nettoyant doux',
			'short'    => 'Un gel nettoyant doux qui élimine maquillage et protection solaire sans tirailler la peau.',
			'long'     => 'Mousse légèrement et se rince facilement. Convient à tous les types de peau, matin et soir.',
			'benefits' => "Élimine maquillage et SPF\nPréserve la barrière cutanée\nAucun tiraillement après le rinçage",
			'how'      => 'Massez une pression sur peau mouillée pendant 30 secondes, puis rincez à l’eau tiède.',
			'ing'      => "Coco-glucoside\nGlycérine\nExtrait de camomille",
		),
		'ar'    => array(
			'name'     => 'غسول لطيف',
			'short'    => 'جل منظّف لطيف يزيل المكياج والواقي الشمسي دون أن يترك البشرة مشدودة.',
			'long'     => 'يكوّن رغوة خفيفة ويُشطف بسهولة. مناسب لكل أنواع البشرة، صباحًا ومساءً.',
			'benefits' => "يزيل المكياج والواقي الشمسي\nيحافظ على حاجز البشرة\nلا شعور بالشدّ بعد الشطف",
			'how'      => 'دلّك ضغطة واحدة على بشرة مبلّلة لمدّة 30 ثانية، ثم اشطف بماء فاتر.',
			'ing'      => "كوكو غلوكوزيد\nغليسرين\nمستخلص البابونج",
		),
	),
	array(
		'key'   => 'night-cream',
		'slug'  => 'creme-de-nuit',
		'price' => '64',
		'cat'   => 'moisturisers',
		'tint'  => '#ecdcd8',
		'sales' => 40,
		'tags'  => array( 'nourishing', 'repairing' ),
		'fr'    => array(
			'name'     => 'Crème de nuit',
			'short'    => 'Une crème de nuit riche au beurre de karité et au squalane qui répare la barrière cutanée pendant votre sommeil.',
			'long'     => 'Réveillez-vous avec une peau douce et reposée. Riche sans être grasse, elle pénètre en moins d’une minute.',
			'benefits' => "Hydratation intense pendant la nuit\nSoutient la barrière cutanée\nPeau plus douce au réveil",
			'how'      => 'Dernière étape de votre routine du soir. Appliquez une noisette sur le visage et le cou.',
			'ing'      => "Beurre de karité\nSqualane\nCéramide NP",
		),
		'ar'    => array(
			'name'     => 'كريم الليل',
			'short'    => 'كريم ليلي غني بزبدة الشيا والسكوالان يرمّم حاجز البشرة أثناء نومك.',
			'long'     => 'استيقظ ببشرة ناعمة ومرتاحة. غني دون أن يكون دهنيًا، ويتغلغل في أقلّ من دقيقة.',
			'benefits' => "ترطيب مكثّف طوال الليل\nيدعم حاجز البشرة\nبشرة أنعم في الصباح",
			'how'      => 'الخطوة الأخيرة في روتينك المسائي. ضع كمية بحجم حبة البازلاء على الوجه والرقبة.',
			'ing'      => "زبدة الشيا\nسكوالان\nسيراميد NP",
		),
	),
);

foreach ( $products as $data ) {
	if ( get_page_by_path( $data['slug'], OBJECT, 'product' ) ) {
		WP_CLI::log( 'skip   ' . $data['slug'] . ' (exists)' );
		continue;
	}

	// The pictures are uploaded once and shared by both languages.
	$main  = seed_attach( $images_dir . $data['key'] . '.png', 0 );
	$scene = seed_attach( $images_dir . $data['key'] . '-scene.jpg', 0 );

	$ids = array();
	foreach ( array( 'fr', 'ar' ) as $lang ) {
		$text    = $data[ $lang ];
		$product = new WC_Product_Simple();
		$product->set_name( $text['name'] );
		$product->set_slug( 'fr' === $lang ? $data['slug'] : $data['slug'] . '-ar' );
		$product->set_status( 'publish' );
		$product->set_regular_price( $data['price'] );
		$product->set_short_description( $text['short'] );
		$product->set_description( $text['long'] );
		$product->set_stock_status( 'instock' );
		$product->set_featured( ! empty( $data['featured'] ) );
		$product->set_reviews_allowed( true );
		$product->set_category_ids( array( $cats[ $data['cat'] ][ $lang ] ) );
		$product->set_tag_ids(
			array_map(
				function ( $tag_key ) use ( $tags, $lang ) {
					return $tags[ $tag_key ][ $lang ];
				},
				$data['tags']
			)
		);
		if ( $main ) {
			$product->set_image_id( $main );
		}
		if ( $scene ) {
			$product->set_gallery_image_ids( array( $scene ) );
		}
		$product->set_total_sales( $data['sales'] );
		$id = $product->save();

		update_post_meta( $id, '_shop_tint', $data['tint'] );
		update_post_meta( $id, '_shop_benefits', $text['benefits'] );
		update_post_meta( $id, '_shop_how_to_use', $text['how'] );
		update_post_meta( $id, '_shop_key_ingredients', $text['ing'] );

		pll_set_post_language( $id, $lang );
		$ids[ $lang ] = $id;
		WP_CLI::log( 'added  ' . $product->get_slug() . ' (#' . $id . ')' );
	}
	pll_save_post_translations( $ids );
}

// ---------------------------------------------------------------------------
// A few sample reviews on the featured serum, so the stars show up.
// ---------------------------------------------------------------------------
$review_sets = array(
	'serum-apaisant'    => array(
		array( 'Amel', 5, 'Ma peau était toute rouge après l’été. Deux semaines plus tard, elle est redevenue calme.' ),
		array( 'Yassine', 5, 'Sans odeur, pénètre vite. Parfait pour les peaux sensibles.' ),
		array( 'Ines', 4, 'Texture agréable. J’aurais aimé un plus grand flacon.' ),
		array( 'Rim', 5, 'Ma sœur et moi l’utilisons tous les soirs maintenant.' ),
	),
	'serum-apaisant-ar' => array(
		array( 'أمل', 5, 'كانت بشرتي حمراء جدًا بعد الصيف. بعد أسبوعين عادت هادئة.' ),
		array( 'ياسين', 5, 'بدون رائحة ويمتصّ بسرعة. مناسب للبشرة الحساسة.' ),
		array( 'إيناس', 4, 'قوامه رائع. تمنّيت لو كانت القارورة أكبر.' ),
		array( 'ريم', 5, 'أنا وأختي نستعمله كل ليلة الآن.' ),
	),
);
foreach ( $review_sets as $review_slug => $reviews ) {
	$reviewed = get_page_by_path( $review_slug, OBJECT, 'product' );
	if ( ! $reviewed || get_comments(
		array(
			'post_id' => $reviewed->ID,
			'count'   => true,
		)
	) ) {
		continue;
	}
	$sum    = 0;
	$counts = array();
	foreach ( $reviews as $review ) {
		$comment_id = wp_insert_comment(
			array(
				'comment_post_ID'  => $reviewed->ID,
				'comment_author'   => $review[0],
				'comment_content'  => $review[2],
				'comment_type'     => 'review',
				'comment_approved' => 1,
			)
		);
		add_comment_meta( $comment_id, 'rating', $review[1] );
		$sum                 += $review[1];
		$counts[ $review[1] ] = isset( $counts[ $review[1] ] ) ? $counts[ $review[1] ] + 1 : 1;
	}
	$reviewed_product = wc_get_product( $reviewed->ID );
	$reviewed_product->set_rating_counts( $counts );
	$reviewed_product->set_average_rating( round( $sum / count( $reviews ), 2 ) );
	$reviewed_product->set_review_count( count( $reviews ) );
	$reviewed_product->save();
	WP_CLI::log( 'added  sample reviews on ' . $review_slug );
}

// ---------------------------------------------------------------------------
// Pages.
// ---------------------------------------------------------------------------
$about   = seed_page(
	'a-propos',
	array(
		'fr' => 'À propos',
		'ar' => 'من نحن',
	),
	array(
		'fr' => '<p>Nous sommes une petite boutique de soins à Sousse. Nous choisissons des formules simples, avec peu d’ingrédients bien étudiés, et nous vous disons honnêtement à quoi sert chacun.</p>',
		'ar' => '<p>نحن متجر صغير لمنتجات العناية بالبشرة في سوسة. نختار تركيبات بسيطة بمكوّنات قليلة ومدروسة جيدًا، ونخبرك بصدق بما يفعله كل منها.</p>',
	)
);
$contact = seed_page(
	'contact',
	array(
		'fr' => 'Contact',
		'ar' => 'اتصل بنا',
	),
	array(
		'fr' => '<p>Une question sur votre peau ou votre commande ? Appelez-nous, écrivez-nous ou envoyez un message sur WhatsApp. Nous répondons sous 24 heures, du lundi au samedi.</p>[shop_contact]',
		'ar' => '<p>لديك سؤال عن بشرتك أو طلبك؟ اتصل بنا أو راسلنا أو أرسل رسالة عبر واتساب. نردّ خلال يوم واحد، من الاثنين إلى السبت.</p>[shop_contact]',
	)
);

// ---------------------------------------------------------------------------
// Legal pages. Demo wording based on Tunisian law (loi n° 2000-83 on electronic commerce,
// loi organique n° 2004-63 on personal data). The shop owner must check them with a lawyer
// and fill in the real company details before going live.
// ---------------------------------------------------------------------------
$terms = seed_page(
	'conditions-generales-de-vente',
	array(
		'fr' => 'Conditions générales de vente',
		'ar' => 'الشروط العامة للبيع',
	),
	array(
		'fr' => '<h2>1. Objet</h2><p>Ces conditions s’appliquent à toute commande passée sur ce site par un client résidant en Tunisie. Passer commande vaut acceptation de ces conditions.</p>'
			. '<h2>2. Prix</h2><p>Les prix sont indiqués en dinars tunisiens (TND), toutes taxes comprises. Les frais de livraison sont affichés avant la validation de la commande.</p>'
			. '<h2>3. Commande</h2><p>La commande est confirmée par e-mail ou par téléphone. Nous pouvons annuler une commande si le produit n’est plus disponible ou si les coordonnées données sont incomplètes ; vous en êtes alors prévenu.</p>'
			. '<h2>4. Paiement</h2><p>Le paiement se fait en espèces à la livraison ou par virement bancaire avant l’expédition.</p>'
			. '<h2>5. Livraison</h2><p>Nous livrons dans les 24 gouvernorats, en 2 à 5 jours ouvrables. Les tarifs dépendent de la région et la livraison est offerte dès 150 TND d’achat. Voir la page <a href="/livraison-et-retours/">Livraison et retours</a>.</p>'
			. '<h2>6. Droit de rétractation</h2><p>Conformément à l’article 30 de la loi n° 2000-83, vous disposez de 10 jours ouvrables à compter de la réception pour retourner un produit non ouvert. Le remboursement est fait sous 10 jours après réception du retour.</p>'
			. '<h2>7. Réclamations</h2><p>Pour toute question ou réclamation, contactez-nous via la page <a href="/contact/">Contact</a>.</p>',
		'ar' => '<h2>1. الموضوع</h2><p>تنطبق هذه الشروط على كل طلب يتمّ عبر هذا الموقع من قبل حريف مقيم في تونس. إتمام الطلب يعني قبول هذه الشروط.</p>'
			. '<h2>2. الأسعار</h2><p>الأسعار معروضة بالدينار التونسي وتشمل جميع الأداءات. تُعرض مصاريف التوصيل قبل تأكيد الطلب.</p>'
			. '<h2>3. الطلب</h2><p>يتمّ تأكيد الطلب عبر البريد الإلكتروني أو الهاتف. يمكننا إلغاء الطلب إذا لم يعد المنتج متوفّرًا أو إذا كانت المعطيات ناقصة، وسنعلمك بذلك.</p>'
			. '<h2>4. الدفع</h2><p>يتمّ الدفع نقدًا عند الاستلام أو بتحويل بنكي قبل الإرسال.</p>'
			. '<h2>5. التوصيل</h2><p>نوصّل إلى الولايات الـ24 في أجل من 2 إلى 5 أيام عمل. تختلف المصاريف حسب الجهة، والتوصيل مجاني ابتداءً من 150 دينارًا.</p>'
			. '<h2>6. حقّ التراجع</h2><p>طبقًا للفصل 30 من القانون عدد 83 لسنة 2000، لديك 10 أيام عمل من تاريخ الاستلام لإرجاع منتج غير مفتوح. يتمّ الاسترجاع في أجل 10 أيام من استلامنا للمنتج.</p>'
			. '<h2>7. الشكاوى</h2><p>لأيّ سؤال أو شكوى، تواصل معنا عبر صفحة «اتصل بنا».</p>',
	)
);
$legal = seed_page(
	'mentions-legales',
	array(
		'fr' => 'Mentions légales',
		'ar' => 'البيانات القانونية',
	),
	array(
		'fr' => '<p><strong>Éditeur :</strong> Sahelia (boutique de démonstration), Avenue Habib Bourguiba, 4000 Sousse, Tunisie.</p>'
			. '<p><strong>Identifiant fiscal / RNE :</strong> à compléter par le commerçant.</p>'
			. '<p><strong>Contact :</strong> voir la page <a href="/contact/">Contact</a>.</p>'
			. '<p><strong>Hébergement :</strong> à compléter (nom et adresse de l’hébergeur).</p>'
			. '<p><strong>Photos :</strong> Unsplash (licence Unsplash) et visuels produits réalisés pour la boutique.</p>',
		'ar' => '<p><strong>الناشر:</strong> Sahelia (متجر تجريبي)، شارع الحبيب بورقيبة، 4000 سوسة، تونس.</p>'
			. '<p><strong>المعرّف الجبائي / السجل الوطني للمؤسسات:</strong> يُكمله التاجر.</p>'
			. '<p><strong>الاتصال:</strong> انظر صفحة «اتصل بنا».</p>'
			. '<p><strong>الاستضافة:</strong> يُكمل لاحقًا (اسم المستضيف وعنوانه).</p>'
			. '<p><strong>الصور:</strong> Unsplash (رخصة Unsplash) وصور منتجات أُنجزت للمتجر.</p>',
	)
);
$privacy = seed_page(
	'politique-de-confidentialite',
	array(
		'fr' => 'Politique de confidentialité',
		'ar' => 'سياسة الخصوصية',
	),
	array(
		'fr' => '<h2>Données collectées</h2><p>Pour traiter votre commande, nous collectons votre nom, votre téléphone, votre adresse de livraison et, si vous le donnez, votre e-mail.</p>'
			. '<h2>Utilisation</h2><p>Ces données servent uniquement à préparer, livrer et suivre votre commande. Elles sont transmises au livreur et ne sont jamais vendues.</p>'
			. '<h2>Durée de conservation</h2><p>Les commandes sont gardées le temps exigé par la loi comptable, les comptes clients jusqu’à leur suppression.</p>'
			. '<h2>Cookies</h2><p>Le site utilise seulement les cookies nécessaires à son fonctionnement : le panier et la langue choisie. Aucun cookie publicitaire ni de mesure d’audience.</p>'
			. '<h2>Vos droits</h2><p>Conformément à la loi organique n° 2004-63, vous pouvez accéder à vos données, les corriger ou demander leur suppression en nous écrivant via la page <a href="/contact/">Contact</a>.</p>',
		'ar' => '<h2>المعطيات التي نجمعها</h2><p>لمعالجة طلبك نجمع اسمك ورقم هاتفك وعنوان التوصيل، وبريدك الإلكتروني إن قدّمته.</p>'
			. '<h2>الاستعمال</h2><p>تُستعمل هذه المعطيات فقط لتحضير طلبك وتوصيله ومتابعته. تُرسل إلى عون التوصيل ولا تُباع أبدًا.</p>'
			. '<h2>مدّة الحفظ</h2><p>تُحفظ الطلبات طوال المدّة التي يفرضها القانون المحاسبي، وتُحفظ الحسابات إلى حين حذفها.</p>'
			. '<h2>ملفات تعريف الارتباط</h2><p>يستعمل الموقع فقط الملفات الضرورية لعمله: السلة واللغة المختارة. لا توجد ملفات إشهارية أو لقياس عدد الزوار.</p>'
			. '<h2>حقوقك</h2><p>طبقًا للقانون الأساسي عدد 63 لسنة 2004، يمكنك الاطّلاع على معطياتك أو تصحيحها أو طلب حذفها بمراسلتنا عبر صفحة «اتصل بنا».</p>',
	)
);
$returns = seed_page(
	'livraison-et-retours',
	array(
		'fr' => 'Livraison et retours',
		'ar' => 'التوصيل والإرجاع',
	),
	array(
		'fr' => '<h2>Délais</h2><p>Les commandes passées avant 14 h sont préparées le jour même. Comptez 1 à 2 jours ouvrables pour le Sahel et le Grand Tunis, 3 à 5 jours pour le reste du pays.</p>'
			. '<h2>Tarifs</h2><p>Le prix dépend de votre gouvernorat et s’affiche au moment de la commande. La livraison est offerte dès 150 TND d’achat.</p>'
			. '<h2>Paiement à la livraison</h2><p>Vous payez en espèces au livreur. Merci de préparer le montant exact.</p>'
			. '<h2>Retours</h2><p>Un produit non ouvert peut être retourné sous 10 jours ouvrables. Contactez-nous avant de le renvoyer. Un produit abîmé à la livraison est échangé sans frais.</p>',
		'ar' => '<h2>الآجال</h2><p>الطلبات قبل الساعة الثانية بعد الظهر تُحضّر في نفس اليوم. احسب يومًا إلى يومين للساحل وتونس الكبرى، ومن 3 إلى 5 أيام لبقية الولايات.</p>'
			. '<h2>المصاريف</h2><p>يختلف السعر حسب ولايتك ويظهر عند إتمام الطلب. التوصيل مجاني ابتداءً من 150 دينارًا.</p>'
			. '<h2>الدفع عند الاستلام</h2><p>تدفع نقدًا لعون التوصيل. يُرجى تحضير المبلغ بالضبط.</p>'
			. '<h2>الإرجاع</h2><p>يمكن إرجاع منتج غير مفتوح في أجل 10 أيام عمل. تواصل معنا قبل الإرسال. يُستبدل المنتج المتضرّر عند التوصيل دون مصاريف.</p>',
	)
);

// WooCommerce shows "I accept the terms" on the checkout, WordPress links the privacy page.
update_option( 'woocommerce_terms_page_id', $terms['fr'] );
update_option( 'wp_page_for_privacy_policy', $privacy['fr'] );
$default_privacy = get_page_by_path( 'privacy-policy' );
if ( $default_privacy ) {
	wp_delete_post( $default_privacy->ID, true );
}

// The theme styles the cart and checkout blocks. A WP-CLI install can create the older
// shortcode pages instead, so swap them for WooCommerce's default block content.
/**
 * Gives the seed access to WooCommerce's default cart and checkout block content.
 */
class Seed_WC_Pages extends WC_Install {
	/**
	 * Default block content for a page.
	 *
	 * @param string $page cart or checkout.
	 * @return string
	 */
	public static function block_content( $page ) {
		return 'cart' === $page ? self::get_cart_block_content() : self::get_checkout_block_content();
	}
}
foreach ( array( 'cart', 'checkout' ) as $block_page ) {
	$block_page_id = (int) get_option( 'woocommerce_' . $block_page . '_page_id' );
	if ( $block_page_id > 0 && has_shortcode( get_post_field( 'post_content', $block_page_id ), 'woocommerce_' . $block_page ) ) {
		wp_update_post(
			array(
				'ID'           => $block_page_id,
				'post_content' => Seed_WC_Pages::block_content( $block_page ),
			)
		);
		WP_CLI::log( 'changed ' . $block_page . ' page to blocks' );
	}
}

// WooCommerce pages: French titles and slugs, plus an Arabic copy linked as translation.
// The shop page stays French only, see shop-extras/includes/multilingual.php.
$shop_page_id = wc_get_page_id( 'shop' );
if ( $shop_page_id > 0 ) {
	wp_update_post(
		array(
			'ID'         => $shop_page_id,
			'post_title' => 'Boutique',
			'post_name'  => 'boutique',
		)
	);
}

$wc_pages = array(
	'cart'      => array( 'panier', 'Panier', 'السلة' ),
	'checkout'  => array( 'commande', 'Commande', 'إتمام الطلب' ),
	'myaccount' => array( 'mon-compte', 'Mon compte', 'حسابي' ),
);
foreach ( $wc_pages as $wc_key => $wc_page ) {
	$fr_id = (int) get_option( 'woocommerce_' . $wc_key . '_page_id' );
	if ( $fr_id <= 0 ) {
		continue;
	}
	wp_update_post(
		array(
			'ID'         => $fr_id,
			'post_title' => $wc_page[1],
			'post_name'  => $wc_page[0],
		)
	);
	pll_set_post_language( $fr_id, 'fr' );

	$ar_id = pll_get_post( $fr_id, 'ar' );
	if ( ! $ar_id ) {
		$ar_id = (int) wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $wc_page[2],
				'post_name'    => $wc_page[0] . '-ar',
				'post_content' => get_post_field( 'post_content', $fr_id ),
			)
		);
		pll_set_post_language( $ar_id, 'ar' );
		pll_save_post_translations(
			array(
				'fr' => $fr_id,
				'ar' => $ar_id,
			)
		);
		WP_CLI::log( 'added  page ' . $wc_page[0] . '-ar' );
	}
}

// ---------------------------------------------------------------------------
// One menu per language.
// ---------------------------------------------------------------------------
$menus = array(
	'fr' => array( 'Menu FR', 'Accueil', 'Boutique' ),
	'ar' => array( 'Menu AR', 'الرئيسية', 'المتجر' ),
);
$menu_ids = array();
foreach ( $menus as $lang => $menu ) {
	$existing_menu = wp_get_nav_menu_object( $menu[0] );
	if ( $existing_menu ) {
		$menu_ids[ $lang ] = (int) $existing_menu->term_id;
		continue;
	}
	$menu_id = wp_create_nav_menu( $menu[0] );
	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'  => $menu[1],
			'menu-item-url'    => pll_home_url( $lang ),
			'menu-item-type'   => 'custom',
			'menu-item-status' => 'publish',
		)
	);
	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'  => $menu[2],
			'menu-item-type'   => 'post_type_archive',
			'menu-item-object' => 'product',
			'menu-item-status' => 'publish',
		)
	);
	foreach ( array( $about[ $lang ], $contact[ $lang ] ) as $menu_page_id ) {
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $menu_page_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
	}
	$menu_ids[ $lang ] = (int) $menu_id;
	WP_CLI::log( 'added  ' . $menu[0] );
}
PLL()->options->set( 'nav_menus', array( get_stylesheet() => array( 'primary' => $menu_ids ) ) );
PLL()->options->save();
$locations            = get_theme_mod( 'nav_menu_locations', array() );
$locations['primary'] = $menu_ids['fr'];
set_theme_mod( 'nav_menu_locations', $locations );

// ---------------------------------------------------------------------------
// Shop settings.
// ---------------------------------------------------------------------------

// Delivery zones per governorate tier come from the shop-extras plugin.
shop_extras_create_default_zones();

// WooCommerce 9+ ships with "coming soon" mode on, which hides the whole shop from visitors.
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_store_pages_only', 'no' );

// Tunisian dinar, written the local way: 38,000 TND.
update_option( 'woocommerce_currency', 'TND' );
update_option( 'woocommerce_currency_pos', 'right_space' );
update_option( 'woocommerce_price_num_decimals', '3' );
update_option( 'woocommerce_price_decimal_sep', ',' );
update_option( 'woocommerce_price_thousand_sep', ' ' );

// Sell and deliver in Tunisia only, no taxes on top of the shown prices.
update_option( 'woocommerce_default_country', 'TN:TN51' );
update_option( 'woocommerce_allowed_countries', 'specific' );
update_option( 'woocommerce_specific_allowed_countries', array( 'TN' ) );
update_option( 'woocommerce_ship_to_countries', 'specific' );
update_option( 'woocommerce_specific_ship_to_countries', array( 'TN' ) );
update_option( 'woocommerce_calc_taxes', 'no' );
update_option( 'woocommerce_weight_unit', 'kg' );
update_option( 'woocommerce_dimension_unit', 'cm' );

// Guests can order without an account, most customers order once.
update_option( 'woocommerce_enable_guest_checkout', 'yes' );
update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'no' );
update_option( 'woocommerce_checkout_company_field', 'hidden' );
update_option( 'woocommerce_checkout_phone_field', 'required' ); // The courier calls before delivering.
update_option( 'woocommerce_checkout_address_2_field', 'optional' );

// Cash on delivery is how most Tunisians pay online.
update_option(
	'woocommerce_cod_settings',
	array(
		'enabled'            => 'yes',
		'title'              => 'Paiement à la livraison',
		'description'        => 'Payez en espèces à la réception de votre commande.',
		'instructions'       => 'Paiement en espèces à la livraison.',
		'enable_for_methods' => array(),
		'enable_for_virtual' => 'no',
	)
);

// Bank transfer for customers who prefer to pay before delivery. The account below is a demo one.
update_option(
	'woocommerce_bacs_settings',
	array(
		'enabled'      => 'yes',
		'title'        => 'Virement bancaire',
		'description'  => 'Payez par virement. Nous envoyons la commande dès réception du paiement.',
		'instructions' => 'Indiquez votre numéro de commande comme référence du virement.',
	)
);
update_option(
	'woocommerce_bacs_accounts',
	array(
		array(
			'account_name'   => 'Sahelia SARL (démo)',
			'account_number' => '00 000 0000000000000 00',
			'bank_name'      => 'Banque de démonstration',
			'sort_code'      => '',
			'iban'           => 'TN59 0000 0000 0000 0000 0000',
			'bic'            => '',
		),
	)
);

// Cash on delivery first, it is what most customers pick.
update_option(
	'woocommerce_gateway_order',
	array(
		'cod'  => 0,
		'bacs' => 1,
	)
);

// Order emails in the shop colours.
update_option( 'woocommerce_email_from_name', 'Sahelia' );
update_option( 'woocommerce_email_base_color', '#d4381a' );
update_option( 'woocommerce_email_background_color', '#f4f4f3' );
update_option( 'woocommerce_email_body_background_color', '#ffffff' );
update_option( 'woocommerce_email_text_color', '#0e0e0e' );
update_option( 'woocommerce_email_footer_text', 'Sahelia, soins simples livrés partout en Tunisie. Paiement à la livraison.' );

// Demo contact details (WooCommerce > Settings > General). The .example domain can never be a real inbox.
update_option( 'woocommerce_store_address', 'Avenue Habib Bourguiba' );
update_option( 'woocommerce_store_city', 'Sousse' );
update_option( 'woocommerce_store_postcode', '4000' );
update_option( 'shop_extras_phone', '+216 73 000 000' );
update_option( 'shop_extras_whatsapp', '+216 20 000 000' );
update_option( 'shop_extras_email', 'bonjour@sahelia.example' );

// French addresses: /produit/serum-apaisant/, /categorie/serums/.
update_option(
	'woocommerce_permalinks',
	array(
		'product_base'           => '/produit',
		'category_base'          => 'categorie',
		'tag_base'               => 'etiquette',
		'attribute_base'         => '',
		'use_verbose_page_rules' => false,
	)
);

// Site language, time zone and dates.
update_option( 'timezone_string', 'Africa/Tunis' );
update_option( 'date_format', 'j F Y' );
update_option( 'time_format', 'H:i' );
update_option( 'start_of_week', 1 );

// Working name for the big wordmark, change it in Settings > General.
if ( in_array( get_option( 'blogname' ), array( 'Local Shop', 'Aesthetique' ), true ) ) {
	update_option( 'blogname', 'Sahelia' );
	update_option( 'blogdescription', 'Soins simples et honnêtes, faits pour le soleil du Sahel' );
}

// Arabic version of the tagline, kept in Polylang's string translations (Languages > Translations).
$ar_language = PLL()->model->get_language( 'ar' );
if ( $ar_language ) {
	$ar_strings = new PLL_MO();
	$ar_strings->import_from_db( $ar_language );
	$ar_strings->add_entry( $ar_strings->make_entry( get_option( 'blogdescription' ), 'عناية بسيطة وصادقة، مصنوعة لشمس الساحل' ) );
	$ar_strings->export_to_db( $ar_language );
}

flush_rewrite_rules();
WP_CLI::success( 'Demo data ready.' );
