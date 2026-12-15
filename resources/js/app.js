import Swiper from 'swiper';
import { Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

import.meta.glob([
    '../images/**',
]);

Swiper.use([Navigation, Pagination]);

document.addEventListener('alpine:init', () => {
    window.Alpine.data('contactWorkspace', () => ({
        activeTab: 'trip',
        tripCopy: {},
        b2bCopy: {},

        init() {
            this.activeTab = this.$el.dataset.initialTab === 'b2b' ? 'b2b' : 'trip';
            this.tripCopy = JSON.parse(this.$el.dataset.tripCopy);
            this.b2bCopy = JSON.parse(this.$el.dataset.b2bCopy);
        },

        selectTab(tab, moveFocus = false) {
            this.activeTab = tab;

            const url = new URL(window.location.href);
            url.searchParams.set('type', tab);
            window.history.replaceState({}, '', url);

            if (moveFocus) {
                this.$nextTick(() => this.$refs[`${tab}Tab`]?.focus());
            }
        },

        moveTab(direction) {
            const nextTab = direction === 'first'
                ? 'trip'
                : direction === 'last'
                    ? 'b2b'
                    : this.activeTab === 'trip' ? 'b2b' : 'trip';

            this.selectTab(nextTab, true);
        },

        field(form, name) {
            return form.elements.namedItem(name)?.value?.trim() || '-';
        },

        syncTripMessage(form) {
            const copy = this.tripCopy;

            this.$refs.tripMessage.value = [
                copy.greeting,
                '',
                copy.intent,
                '',
                `${copy.name}: ${this.field(form, 'customer_name')}`,
                `${copy.destination}: ${this.field(form, 'destination_interest')}`,
                `${copy.date}: ${this.field(form, 'estimated_date')}`,
                `${copy.participants}: ${this.field(form, 'participants')}`,
                `${copy.notes}: ${this.field(form, 'travel_notes')}`,
                '',
                copy.closing,
            ].join('\n');
        },

        syncB2bMessage(form) {
            const copy = this.b2bCopy;

            this.$refs.b2bMessage.value = [
                copy.greeting,
                '',
                copy.intent,
                '',
                `${copy.organization}: ${this.field(form, 'organization_name')}`,
                `${copy.pic}: ${this.field(form, 'pic_name')}`,
                `${copy.email}: ${this.field(form, 'business_email')}`,
                `${copy.type}: ${this.field(form, 'partnership_type')}`,
                `${copy.volume}: ${this.field(form, 'estimated_volume')}`,
                `${copy.needs}: ${this.field(form, 'partnership_needs')}`,
                '',
                copy.closing,
            ].join('\n');
        },
    }));

    window.Alpine.data('tourPricing', (config) => ({
        tiers: config.tiers ?? {},
        pax: config.pax ?? '2',
        selectedTierId: config.selectedTierId ?? null,
        onRequestLabel: config.onRequestLabel ?? '',
        bookingBaseUrl: config.bookingBaseUrl ?? '',
        forPaxTemplate: config.forPaxTemplate ?? '',

        get parsedPax() {
            const raw = String(this.pax ?? '').trim();

            if (!/^\d+$/.test(raw)) {
                return null;
            }

            const count = Number.parseInt(raw, 10);

            return count >= 1 && count <= 1000 ? count : null;
        },

        get isValidPax() {
            return this.parsedPax !== null;
        },

        get effectivePax() {
            return this.parsedPax ?? 1;
        },

        decrementPax() {
            const current = this.parsedPax ?? 1;
            this.pax = String(Math.max(1, Math.min(1000, current - 1)));
        },

        incrementPax() {
            const current = this.parsedPax ?? 1;
            this.pax = String(Math.max(1, Math.min(1000, current + 1)));
        },

        get currentTier() {
            if (this.selectedTierId === null || this.selectedTierId === '') {
                return null;
            }

            return this.tiers[String(this.selectedTierId)] ?? null;
        },

        get currentTierName() {
            return this.currentTier?.name ?? '';
        },

        priceTierFor(tierId, paxCount) {
            const tier = this.tiers[String(tierId)];

            if (!tier || !Array.isArray(tier.prices)) {
                return null;
            }

            return tier.prices.find((price) => (
                paxCount >= price.min_pax
                && (price.max_pax === null || paxCount <= price.max_pax)
            )) ?? null;
        },

        get currentPriceTier() {
            if (!this.isValidPax || !this.currentTier) {
                return null;
            }

            return this.priceTierFor(this.selectedTierId, this.parsedPax);
        },

        get hasFixedPrice() {
            return this.currentPriceTier !== null;
        },

        formatAmount(amount, price) {
            const decimals = price.decimals ?? 0;
            const fixed = Number(amount).toFixed(decimals);
            const [intPart, decPart] = fixed.split('.');
            const grouped = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, price.thousands_sep ?? '.');

            return decimals > 0
                ? `${price.symbol} ${grouped}${price.dec_sep ?? ','}${decPart}`
                : `${price.symbol} ${grouped}`;
        },

        unitPriceForTier(tierId) {
            const price = this.priceTierFor(tierId, this.effectivePax);

            return price ? price.formatted_unit : this.onRequestLabel;
        },

        get formattedPerPerson() {
            return this.currentPriceTier ? this.currentPriceTier.formatted_unit : this.onRequestLabel;
        },

        get formattedTotal() {
            if (!this.currentPriceTier || !this.isValidPax) {
                return this.onRequestLabel;
            }

            return this.formatAmount(this.currentPriceTier.unit_price * this.parsedPax, this.currentPriceTier);
        },

        get forPaxLabel() {
            if (!this.forPaxTemplate) {
                return '';
            }

            return this.forPaxTemplate.replace('__COUNT__', String(this.parsedPax ?? 0));
        },

        get bookingUrl() {
            if (!this.bookingBaseUrl || !this.isValidPax) {
                return null;
            }

            const params = new URLSearchParams();

            if (this.currentTier && this.selectedTierId !== null && this.selectedTierId !== '') {
                params.set('tier', String(this.selectedTierId));
            }

            params.set('pax', String(this.parsedPax));

            return `${this.bookingBaseUrl}?${params.toString()}`;
        },
    }));
});

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-testimonial-swiper').forEach((element) => {
        const section = element.closest('section');

        new Swiper(element, {
            speed: 650,
            spaceBetween: 18,
            slidesPerView: 1,
            navigation: {
                nextEl: section?.querySelector('.swiper-button-next'),
                prevEl: section?.querySelector('.swiper-button-prev'),
            },
            pagination: {
                el: element.querySelector('.swiper-pagination'),
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                },
            },
        });
    });
});
