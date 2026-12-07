import { store, getContext, getElement } from '@wordpress/interactivity';

store( 'aksara-global/case-studies-grid', {
	state: {
		get isActiveSector() {
			const context = getContext();
			const { attributes, ref } = getElement();
			const btnSector =
				attributes?.[ 'data-sector' ] ?? ref?.dataset?.sector ?? '';
			return context.activeSector === btnSector;
		},
		get isCardHidden() {
			const context = getContext();
			const { attributes, ref } = getElement();
			if ( context.activeSector === 'all' ) {
				return false;
			}
			const rawSectors =
				attributes?.[ 'data-sectors' ] ?? ref?.dataset?.sectors ?? '';
			const cardSectors = rawSectors.split( ',' ).filter( Boolean );
			return ! cardSectors.includes( context.activeSector );
		},
	},
	actions: {
		selectSector() {
			const context = getContext();
			const { attributes, ref } = getElement();
			context.activeSector =
				attributes?.[ 'data-sector' ] ?? ref?.dataset?.sector ?? 'all';
		},
	},
} );
