<?php
/**
 * The films from the original static site, imported once on first activation.
 * After that, videos live in wp-admin under Videos and this file is not used.
 *
 * @package mae-films
 */

defined( 'ABSPATH' ) || exit;

return array(
	// Documentaries.
	array( 'id' => '2_eX2rK1Tt0', 'title' => 'Song of Many Tongues', 'cat' => 'Documentaries', 'roles' => 'Editor',
		'blurb' => 'Cut from 8 hours of behind-the-scenes footage of the Grand Union Orchestra’s anniversary event; a love letter to Tony, its conductor and leader of 40 years.' ),
	array( 'id' => 'H-8UIDlapWY', 'title' => 'Who Cares?', 'cat' => 'Documentaries', 'year' => '2022', 'roles' => 'Director · Videographer · Editor',
		'blurb' => 'A documentary on Goldsmiths, University of London after years of restructuring and strikes: how people cared for each other while care in universities was being reduced.' ),

	// Shorts.
	array( 'id' => 'GI3UKxSDj0I', 'title' => 'Prapastie', 'cat' => 'Shorts', 'year' => '2021', 'roles' => 'Videographer · Director · Writer · Editor', 'featured' => true,
		'blurb' => 'Made for a short film competition asking “Where do we go from here?”, a response to how the pandemic changed our lives and who we have become.' ),
	array( 'id' => 'PMwdl4cGnpw', 'title' => 'The Slut I Am', 'cat' => 'Shorts', 'roles' => 'Director · Writer · Editor', 'mature' => true,
		'blurb' => 'The culmination of the project “That Evil Cunt”: interviews, photos and film exploring four people’s relationship to their sexuality, born from an essay of the same name.' ),
	array( 'id' => 'XH2qRTDVZ64', 'title' => 'The Principles of the Honourable Harvest', 'cat' => 'Shorts', 'roles' => 'Director · Videographer · Editor',
		'blurb' => 'The first short film she ever edited: building an edible garden and tending it by the principles in Robin Wall Kimmerer’s Braiding Sweetgrass.' ),

	// Trailers.
	array( 'id' => 'uDjAal-GgDA', 'title' => 'The Poetry Brothel London', 'cat' => 'Trailers', 'year' => 'July 2022', 'roles' => 'Videographer · Editor' ),
	array( 'id' => 'HG_aN4tzcFs', 'title' => 'The Poetry Brothel London', 'cat' => 'Trailers', 'year' => 'September 2022', 'roles' => 'Videographer · Editor' ),
	array( 'id' => 'Z2fMysMho7A', 'title' => 'The Bloody Poets', 'cat' => 'Trailers', 'year' => 'April 2024', 'roles' => 'Videographer · Editor' ),

	// Online content.
	array( 'id' => 'TEkgX_PJ0GQ', 'title' => '5-Minute Body Mindfulness Meditation', 'cat' => 'Online content', 'client' => 'Make Time Count', 'roles' => 'Videographer · Editor' ),
	array( 'id' => 'mt5Bj88nP8Y', 'title' => 'Talk to Your Body: A Guided Mindfulness Exercise', 'cat' => 'Online content', 'client' => 'Make Time Count', 'roles' => 'Videographer · Editor' ),
	array( 'id' => 'i0g7pakJUJg', 'title' => 'How to Love Yourself: A Guided Body-Positivity Exercise', 'cat' => 'Online content', 'client' => 'Make Time Count', 'roles' => 'Editor' ),
	array( 'id' => 'FAdU13JaKM0', 'title' => 'Daily Planning Routine: The Grid Method', 'cat' => 'Online content', 'client' => 'Make Time Count', 'roles' => 'Editor' ),
	array( 'id' => 't5g8tLZDOuQ', 'title' => 'How to Organise Your Life, Study and Self-Care', 'cat' => 'Online content', 'client' => 'Make Time Count', 'roles' => 'Editor' ),
	array( 'id' => 'DftoNwmYRsw', 'title' => '5 Tips for the Best Start to a Successful Year', 'cat' => 'Online content', 'client' => 'Make Time Count', 'roles' => 'Editor' ),
	array( 'id' => 'p4ev4xPnndY', 'title' => 'Let Your Inner Light Shine: A Short Guided Reflection', 'cat' => 'Online content', 'client' => 'Make Time Count', 'roles' => 'Editor' ),
	array( 'id' => '0HAy9xZ6hpM', 'title' => 'Design the Life You Want: A Guided Clarity Exercise', 'cat' => 'Online content', 'client' => 'Make Time Count', 'roles' => 'Editor' ),
	array( 'id' => 'kgpBN4-eIr4', 'title' => 'How to Connect with Others When You Feel You Don’t Belong', 'cat' => 'Online content', 'client' => 'Make Time Count', 'roles' => 'Editor' ),
	array( 'id' => 'ZDeGF5ML2UM', 'title' => 'Beat Perfectionism: Tools to Silence Your Inner Critic', 'cat' => 'Online content', 'client' => 'Make Time Count', 'roles' => 'Editor' ),
);
