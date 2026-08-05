/**
 * Digital Spyders - OpenGraph Plus
 *
 * Admin form validation for the OpenGraph / Social Sharing fieldset.
 * Provides character count warnings and strict-mode save blocking.
 *
 * @category  DigitalSpyders
 * @package   DigitalSpyders_OpenGraphPlus
 * @author    Digital Spyders Development Team
 * @copyright Copyright (c) 2026 Digital Spyders
 */

define([
    'jquery',
    'mage/translate',
    'Magento_Ui/js/lib/validation/utils'
], function ($, $t, utils) {
    'use strict';

    return function (config) {
        var defaults = $.extend({
            titleMaxLength: 60,
            descriptionMaxLength: 160,
            imageTargetWidth: 1200,
            imageTargetHeight: 630,
            strictMode: false
        }, config || {});

        var fieldSelectors = {
            ogTitle: '[data-index="og_title"] input',
            ogDescription: '[data-index="og_description"] textarea',
            twitterTitle: '[data-index="twitter_title"] input',
            twitterDescription: '[data-index="twitter_description"] textarea',
            ogImage: '[data-index="og_image"]',
            twitterImage: '[data-index="twitter_image"]'
        };

        var warningClass = 'dsp-og-warning';
        var errorClass = 'dsp-og-error';

        /**
         * Add or update a warning notice under a field.
         */
        function showNotice(field, message, isError) {
            var $field = $(field).closest('.admin__field');
            var cls = isError ? errorClass : warningClass;
            var $notice = $field.find('.' + cls);

            if (!message) {
                $notice.remove();
                return;
            }

            if ($notice.length === 0) {
                $notice = $('<div class="' + cls + '"></div>');
                $field.find('.admin__field-control').append($notice);
            }
            $notice.text(message);
        }

        /**
         * Validate a title field against the max length.
         */
        function validateTitle(selector, label) {
            $(selector).on('input change', function () {
                var value = $(this).val();
                var length = value ? value.length : 0;
                var message = '';

                if (length > defaults.titleMaxLength) {
                    message = $t('%1 exceeds recommended %2 characters (currently %3).')
                        .replace('%1', label)
                        .replace('%2', defaults.titleMaxLength)
                        .replace('%3', length);
                    showNotice(this, message, defaults.strictMode);
                } else {
                    showNotice(this, '');
                }
            });
        }

        /**
         * Validate a description field against the max length.
         */
        function validateDescription(selector, label) {
            $(selector).on('input change', function () {
                var value = $(this).val();
                var length = value ? value.length : 0;
                var message = '';

                if (length > defaults.descriptionMaxLength) {
                    message = $t('%1 exceeds recommended %2 characters (currently %3).')
                        .replace('%1', label)
                        .replace('%2', defaults.descriptionMaxLength)
                        .replace('%3', length);
                    showNotice(this, message, defaults.strictMode);
                } else {
                    showNotice(this, '');
                }
            });
        }

        /**
         * In strict mode, block the save button when validation fails.
         */
        function setupStrictMode() {
            if (!defaults.strictMode) {
                return;
            }

            // Listen for changes and toggle the save button.
            var $saveButton = $('#save');
            var hasErrors = false;

            function checkErrors() {
                hasErrors = $('.' + errorClass).length > 0;
                $saveButton.prop('disabled', hasErrors);
                if (hasErrors) {
                    $saveButton.addClass('disabled');
                } else {
                    $saveButton.removeClass('disabled');
                }
            }

            // Check on any field change in the fieldset.
            $('[data-index="og_title"], [data-index="og_description"], ' +
              '[data-index="twitter_title"], [data-index="twitter_description"]').on('input change', function () {
                // Re-validate the changed field.
                $(this).trigger('input');
                checkErrors();
            });

            // Initial check.
            setTimeout(checkErrors, 500);
        }

        /**
         * Initialize validation when the fieldset is rendered.
         */
        function init() {
            // Wait for the UI component to render.
            var attempts = 0;
            var interval = setInterval(function () {
                if ($('[data-index="og_title"]').length || attempts > 20) {
                    clearInterval(interval);
                    validateTitle(fieldSelectors.ogTitle, $t('Open Graph Title'));
                    validateTitle(fieldSelectors.twitterTitle, $t('Twitter Title'));
                    validateDescription(fieldSelectors.ogDescription, $t('Open Graph Description'));
                    validateDescription(fieldSelectors.twitterDescription, $t('Twitter Description'));
                    setupStrictMode();
                }
                attempts++;
            }, 500);
        }

        $(document).ready(init);
    };
});
