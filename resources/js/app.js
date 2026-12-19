import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);

Alpine.data('enquiryForm', () => ({
    sending: false,
    hasServices: true,
    groups: [],

    init() {
        // The "Notify me" form has no service list
        if (this.$refs.service) {
            this.groups = [...this.$refs.service.querySelectorAll('optgroup')];
            this.showServices();
        }
    },

    // Phones ignore hidden options, so the other companies' groups are taken out of the list
    showServices() {
        const company = this.$refs.company.value;

        this.groups.forEach((group) => {
            if (group.dataset.company !== company) {
                group.remove();
            } else if (!group.isConnected) {
                this.$refs.service.append(group);
            }
        });

        this.hasServices = this.groups.some((group) => group.isConnected);
    },
}));

Alpine.data('applicationForm', () => ({
    sending: false,

    // Says so before a large file uses up someone's mobile data
    checkCv(input) {
        const file = input.files[0];
        const tooBig = file && file.size > 5 * 1024 * 1024;

        input.setCustomValidity(tooBig ? input.dataset.tooBig : '');
        input.reportValidity();
    },
}));

Alpine.start();
