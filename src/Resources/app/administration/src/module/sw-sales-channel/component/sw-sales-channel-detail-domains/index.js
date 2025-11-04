const { Component } = Shopware;
import template from './sw-sales-channel-detail-domains.html.twig';

Component.override('sw-sales-channel-detail-domains', {
    template,

    methods: {
        onPriorityUpdate(value) {
            this.currentDomain.customFields = {
                ...this.currentDomain.customFields,
                priority: value,
            };
        }
    }
});