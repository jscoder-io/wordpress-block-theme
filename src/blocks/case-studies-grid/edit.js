import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	ToggleControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes } ) {
	const { postsPerPage, columns, showFilters } = attributes;
	const blockProps = useBlockProps();

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Pengaturan Grid Portofolio', 'aksara-global' ) } initialOpen>
					<RangeControl
						label={ __( 'Jumlah Studi Kasus Ditampilkan', 'aksara-global' ) }
						value={ postsPerPage }
						onChange={ ( value ) => setAttributes( { postsPerPage: value } ) }
						min={ 1 }
						max={ 24 }
					/>
					<RangeControl
						label={ __( 'Jumlah Kolom (Desktop)', 'aksara-global' ) }
						value={ columns }
						onChange={ ( value ) => setAttributes( { columns: value } ) }
						min={ 1 }
						max={ 4 }
					/>
					<ToggleControl
						label={ __( 'Tampilkan Filter Sektor Industri', 'aksara-global' ) }
						checked={ showFilters }
						onChange={ ( value ) => setAttributes( { showFilters: value } ) }
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<ServerSideRender
					block="aksara-global/case-studies-grid"
					attributes={ attributes }
				/>
			</div>
		</>
	);
}
