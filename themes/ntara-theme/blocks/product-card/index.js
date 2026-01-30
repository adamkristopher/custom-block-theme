import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, TextControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';

import metadata from './block.json';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );

function Edit( { attributes, setAttributes, context } ) {
	const { showPrice, showButton, buttonText } = attributes;
	const { postId, postType } = context;

	const blockProps = useBlockProps( {
		className: 'wp-block-ntara-product-card',
	} );

	const { title, featuredImage, link } = useSelect(
		( select ) => {
			if ( ! postId ) {
				return { title: '', featuredImage: null, link: '' };
			}

			const post = select( 'core' ).getEntityRecord( 'postType', postType || 'product', postId );
			const media = post?.featured_media
				? select( 'core' ).getMedia( post.featured_media )
				: null;

			return {
				title: post?.title?.rendered || __( 'Product Title', 'ntara-theme' ),
				featuredImage: media?.source_url || null,
				link: post?.link || '#',
			};
		},
		[ postId, postType ]
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Product Card Settings', 'ntara-theme' ) }>
					<ToggleControl
						label={ __( 'Show Price', 'ntara-theme' ) }
						checked={ showPrice }
						onChange={ ( value ) => setAttributes( { showPrice: value } ) }
					/>
					<ToggleControl
						label={ __( 'Show Button', 'ntara-theme' ) }
						checked={ showButton }
						onChange={ ( value ) => setAttributes( { showButton: value } ) }
					/>
					{ showButton && (
						<TextControl
							label={ __( 'Button Text', 'ntara-theme' ) }
							value={ buttonText }
							onChange={ ( value ) => setAttributes( { buttonText: value } ) }
						/>
					) }
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<div className="product-card">
					<div className="product-card__image">
						{ featuredImage ? (
							<img src={ featuredImage } alt={ title } />
						) : (
							<div className="product-card__placeholder">
								{ __( 'No Image', 'ntara-theme' ) }
							</div>
						) }
					</div>
					<div className="product-card__content">
						{ showPrice && (
							<span className="product-card__price">$29.95</span>
						) }
						<h4 className="product-card__title">{ title }</h4>
						{ showButton && (
							<span className="product-card__button">{ buttonText }</span>
						) }
					</div>
				</div>
			</div>
		</>
	);
}
