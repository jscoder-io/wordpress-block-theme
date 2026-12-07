import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes } ) {
	const { postsPerPage, columns, order, showIcon, readMoreLabel } = attributes;
	const blockProps = useBlockProps();

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Pengaturan Grid Layanan', 'aksara-global' ) } initialOpen>
					<RangeControl
						label={ __( 'Jumlah Layanan Ditampilkan', 'aksara-global' ) }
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
					<SelectControl
						label={ __( 'Urutan', 'aksara-global' ) }
						value={ order }
						options={ [
							{ label: __( 'Terlama ke Terbaru (ASC)', 'aksara-global' ), value: 'ASC' },
							{ label: __( 'Terbaru ke Terlama (DESC)', 'aksara-global' ), value: 'DESC' },
						] }
						onChange={ ( value ) => setAttributes( { order: value } ) }
					/>
					<ToggleControl
						label={ __( 'Tampilkan Ikon Layanan', 'aksara-global' ) }
						checked={ showIcon }
						onChange={ ( value ) => setAttributes( { showIcon: value } ) }
					/>
					<TextControl
						label={ __( 'Label Tautan Selengkapnya', 'aksara-global' ) }
						value={ readMoreLabel }
						onChange={ ( value ) => setAttributes( { readMoreLabel: value } ) }
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<ServerSideRender
					block="aksara-global/services-grid"
					attributes={ attributes }
				/>
			</div>
		</>
	);
}
