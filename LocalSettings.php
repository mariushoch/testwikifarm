<?php
require_once '/mwdd/MwddSettings.php';

$wgDebugToolbar = false;
require_once "$IP/includes/DevelopmentSettings.php";
error_reporting( ~E_DEPRECATED );
$wgMainCacheType = CACHE_MEMCACHED;
$wgUseInstantCommons = true;

wfLoadSkin('Vector');
wfLoadSkin( 'MinervaNeue' );
wfLoadExtension('AntiSpoof');
wfLoadExtension('Scribunto');
wfLoadExtension( 'MobileFrontend' );
wfLoadExtension( 'BetaFeatures' );
wfLoadExtension( 'UniversalLanguageSelector' );

wfLoadExtension( 'JsonConfig' );
wfLoadExtension( 'Kartographer' );
$wgKartographerMapServer = 'https://maps.wikimedia.org';

if ( $wgDBname === 'dewiki' ) {
	$wgLanguageCode = 'de';
}

/**
 * CentralAuth / wgConf
 */
wfLoadExtension('CentralAuth');
$wgCentralAuthAutoMigrate = true;
$wgCentralAuthAutoMigrateNonGlobalAccounts = true;
$wgCentralAuthCookies = true;
$wgCentralAuthDatabase = 'centralauth';
$wgVirtualDomainsMapping['virtual-centralauth'] = [ 'db' => $wgCentralAuthDatabase ];
$wgCentralAuthSessionCacheType = CACHE_MEMCACHED;
$wgCentralAuthAutoLoginWikis = [
	'dewiki.mediawiki.local.wmftest.net:8080' => 'dewiki',
	'enwiki.mediawiki.local.wmftest.net:8080' => 'enwiki',
	'metawiki.mediawiki.local.wmftest.net:8080' => 'metawiki',
	'wikidatawiki.mediawiki.local.wmftest.net:8080' => 'wikidatawiki'
];
if ( !defined( 'MW_PHPUNIT_TEST' ) ) {
	# 2026-03: This breaks Wikibase repo special page tests, e.g. SpecialNewItemTest
	$wgCentralAuthLoginWiki = 'metawiki';
}
$wgLocalDatabases = array_values( $wgCentralAuthAutoLoginWikis );
$wgConf->wikis = $wgLocalDatabases;
$wgConf->suffixes = [ 'wiki' ];
$wgConf->localVHosts = [ 'localhost' ];
$wgConf->settings = [
	'wgServer' => [
		'dewiki' => "//dewiki.mediawiki.local.wmftest.net:8080",
		'enwiki' => "//enwiki.mediawiki.local.wmftest.net:8080",
		'metawiki' => "//metawiki.mediawiki.local.wmftest.net:8080",
		'wikidatawiki' => "//wikidatawiki.mediawiki.local.wmftest.net:8080",
	],
	'wgCanonicalServer' => [
		'dewiki' => "http://dewiki.mediawiki.local.wmftest.net:8080",
		'enwiki' => "http://enwiki.mediawiki.local.wmftest.net:8080",
		'metawiki' => "http://metawiki.mediawiki.local.wmftest.net:8080",
		'wikidatawiki' => "http://wikidatawiki.mediawiki.local.wmftest.net:8080",
	],
	'wgArticlePath' => [
		// Same on all wikis
		'default' => $wgArticlePath,
	],
];
$wgCrossSiteAJAXdomains = [
	'*.mediawiki.local.wmftest.net:8080'
];

/**
 * Wikibase
 */
wfLoadExtension( 'WikibaseLexeme' );
$repoDatabase = 'wikidatawiki';
wfLoadExtension( 'WikibaseClient', "$IP/extensions/Wikibase/extension-client.json" );
require_once "$IP/extensions/Wikibase/client/ExampleSettings.php";

$wgWBClientSettings['siteGroup'] = 'wikipedia';

wfLoadExtension( 'EntitySchema' );
$wgEntitySchemaIsRepo = $wgDBname === $repoDatabase;
$wgEntitySchemaEnableDatatype = true;
if ( $wgDBname === $repoDatabase ) {
	wfLoadExtension( 'WikibaseRepository', "$IP/extensions/Wikibase/extension-repo.json" );
	require_once "$IP/extensions/Wikibase/repo/ExampleSettings.php";
	$wgWBClientSettings['siteGroup'] = 'wikidata';
	wfLoadExtension( 'WikibaseQualityConstraints' );
	if ( file_exists( __DIR__ . '/LocalSettings.WikibaseQualityConstraints.php' ) ) {
		require_once __DIR__ . '/LocalSettings.WikibaseQualityConstraints.php';
	}
} elseif ( $wgDBname === 'metawiki' ) {
	$wgWBClientSettings['siteGroup'] = 'meta';
}
$wgWBClientSettings['repoUrl'] = $wgConf->get( 'wgServer', $repoDatabase );
$wgWBClientSettings['siteLinkGroups'] = ['wikipedia', 'special'];
$wgWBClientSettings['specialSiteLinkGroups'] = ['meta', 'wikidata'];
$wgWBRepoSettings['siteLinkGroups'] = $wgWBClientSettings['siteLinkGroups'];
$wgWBRepoSettings['specialSiteLinkGroups'] = $wgWBClientSettings['specialSiteLinkGroups'];
$wgWBRepoSettings['localClientDatabases'] = array_combine( $wgLocalDatabases, $wgLocalDatabases );
$wgWBRepoSettings['tmpEnableMulLanguageCode'] = true;
$wgWBRepoSettings['tmpEnableMobileEditingUIBetaFeature'] = true;
$wgWBRepoSettings['tmpMobileEditingUI'] = true;
$wgWBRepoSettings['tmpEnableScopedTypeaheadSearch'] = true;
$wgWBRepoSettings['tmpFederatedItemsExperimentalEnabled'] = true;
$wgWBClientSettings['repoDatabase'] = $repoDatabase;
$wgWBClientSettings['injectRecentChanges'] = true;
$entitySources = [
	'wikidata' => [
		'entityNamespaces' => [
			'item' => 120,
			'property' => 122,
			'lexeme' => 146,
		],
		'repoDatabase' => 'wikidatawiki',
		'baseUri' => 'http://wikidatawiki.mediawiki.local.wmftest.net:8080/entity/',
		'rdfNodeNamespacePrefix' => 'wd',
		'rdfPredicateNamespacePrefix' => '',
		'interwikiPrefix' => 'wd',
	]
];
$wgWBClientSettings['entitySources'] = $entitySources;
$wgWBClientSettings['itemAndPropertySourceName'] = 'wikidata';
$wgLexemeEnableDataTransclusion = true;

if ( isset( $wgKartographerMapServer ) && $wgKartographerMapServer ) {
	$wgWBRepoSettings['useKartographerGlobeCoordinateFormatter'] = true;
	$wgWBClientSettings['useKartographerGlobeCoordinateFormatter'] = true;
}

if(gethostbyname('opensearch') !== 'opensearch') {
	wfLoadExtension( 'Elastica' );
	wfLoadExtension( 'CirrusSearch' );
	$wgSearchType = 'CirrusSearch';
	$wgWBCSUseCirrus = true;
	$wgDBname === $repoDatabase && wfLoadExtension( 'WikibaseCirrusSearch' );
	$wgWBRepoSettings['searchIndexTypes'] = function() {
		// Try to index everything
		return Wikibase\Repo\WikibaseRepo::getDataTypeFactory()->getTypeIds();
	};
}
