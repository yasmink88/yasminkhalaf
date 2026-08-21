<?php
// This file is generated. Do not modify it manually.
return array(
	'carousel' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/carousel',
		'version' => '0.1.0',
		'title' => 'Carousel',
		'category' => 'media',
		'icon' => 'slides',
		'description' => 'A block for creating carousels from content',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			)
		),
		'textdomain' => 'carousel',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js',
		'attributes' => array(
			'itemsToShow' => array(
				'type' => 'integer',
				'default' => 3
			),
			'autoplay' => array(
				'type' => 'boolean',
				'default' => false
			),
			'showNavigation' => array(
				'type' => 'boolean',
				'default' => false
			),
			'showDots' => array(
				'type' => 'boolean',
				'default' => true
			)
		)
	),
	'flip-card' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/flip-card',
		'version' => '0.1.0',
		'title' => 'Flip Card',
		'category' => 'media',
		'icon' => 'admin-page',
		'description' => 'A flip card block that allows you to display content that flips between front and back.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'flip-card',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js',
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'description' => array(
				'type' => 'string',
				'default' => ''
			),
			'coverImage' => array(
				'type' => 'string',
				'default' => ''
			),
			'link' => array(
				'type' => 'string',
				'default' => ''
			)
		)
	),
	'multi-column' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/multi-column',
		'version' => '0.1.0',
		'title' => 'Multi-Column',
		'category' => 'design',
		'icon' => 'columns',
		'description' => 'Multi-column block to display content in multiple columns.',
		'example' => array(
			
		),
		'parent' => array(
			'core/post-content'
		),
		'keywords' => array(
			'newspaper',
			'columns',
			'flow',
			'text'
		),
		'supports' => array(
			'html' => true,
			'color' => array(
				
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'align' => array(
				'wide',
				'full'
			)
		),
		'textdomain' => 'multi-column',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'attributes' => array(
			'columnCount' => array(
				'type' => 'integer',
				'default' => 4
			),
			'columnWidth' => array(
				'type' => 'number',
				'default' => 200
			),
			'columnGap' => array(
				'type' => 'integer',
				'default' => 40
			),
			'columnRuleStyle' => array(
				'type' => 'string',
				'default' => 'solid'
			),
			'columnRuleColor' => array(
				'type' => 'string',
				'default' => '#000000'
			),
			'columnRuleWidth' => array(
				'type' => 'integer',
				'default' => 1
			)
		)
	),
	'recent-projects' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/recent-projects',
		'version' => '0.1.0',
		'title' => 'Recent Projects',
		'category' => 'widgets',
		'icon' => 'layout',
		'description' => 'A block to display featured, most recent or all projects in the portfolio section.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => true,
			'align' => array(
				'wide',
				'full'
			)
		),
		'attributes' => array(
			'postsToShow' => array(
				'type' => 'number',
				'default' => 3
			),
			'order' => array(
				'type' => 'string',
				'default' => 'desc'
			),
			'orderBy' => array(
				'type' => 'string',
				'default' => 'date'
			),
			'displayFeaturedImage' => array(
				'type' => 'boolean',
				'default' => true
			),
			'displayCategories' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'textdomain' => 'recent-projects',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'timeline' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/timeline',
		'version' => '0.1.0',
		'title' => 'Timeline',
		'category' => 'widgets',
		'icon' => 'menu',
		'description' => 'An alternating timeline block with editable titles and subtitles.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'items' => array(
				'type' => 'array',
				'default' => array(
					array(
						'subtitle' => 'Company/Date',
						'title' => 'Job Title'
					)
				)
			)
		),
		'textdomain' => 'timeline',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	)
);
