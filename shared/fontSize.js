// Font size management
const FontSizeManager = {
    minSize: 12,
    maxSize: 24,
    step: 2,
    baseFontSize: 16, // Base font size for calculations
    basePercentage: 18, // Base size for percentage calculation (100%)

    init() {
        // Load saved font size on page load
        const savedSize = localStorage.getItem('fontSize');
        if (savedSize) {
            this.updateFontSize(savedSize);
        }
    },

    increase() {
        const currentSize = parseFloat(getComputedStyle(document.documentElement).fontSize);
        const newSize = Math.min(currentSize + this.step, this.maxSize);
        this.updateFontSize(newSize + 'px');
    },

    decrease() {
        const currentSize = parseFloat(getComputedStyle(document.documentElement).fontSize);
        const newSize = Math.max(currentSize - this.step, this.minSize);
        this.updateFontSize(newSize + 'px');
    },

    // Convert pixels to percentage
    pixelsToPercentage(pixels) {
        const percentage = Math.round((parseFloat(pixels) / this.basePercentage) * 100);
        return `${percentage}%`;
    },

    updateFontSize(size) {
        // Update root font size
        document.documentElement.style.fontSize = size;
        
        // Update font size display if it exists
        const fontSizeDisplay = document.getElementById('fontSizeDisplay');
        if (fontSizeDisplay) {
            fontSizeDisplay.textContent = this.pixelsToPercentage(size);
        }

        // Calculate scale factor based on new size
        const scaleFactor = parseFloat(size) / this.baseFontSize;

        // Update textareas
        const textareas = document.querySelectorAll('textarea');
        textareas.forEach(textarea => {
            const originalSize = textarea.getAttribute('data-original-size') || '14px';
            const newTextareaSize = `${parseFloat(originalSize) * scaleFactor}px`;
            textarea.style.fontSize = newTextareaSize;
        });

        // Update select elements
        const selects = document.querySelectorAll('select');
        selects.forEach(select => {
            const originalSize = select.getAttribute('data-original-size') || '14px';
            const newSelectSize = `${parseFloat(originalSize) * scaleFactor}px`;
            select.style.fontSize = newSelectSize;
            // Adjust padding for select elements
            const originalPadding = select.getAttribute('data-original-padding') || '8px';
            const newPadding = `${parseFloat(originalPadding) * scaleFactor}px`;
            select.style.padding = newPadding;
        });

        // Update input elements
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            const originalSize = input.getAttribute('data-original-size') || '14px';
            const newInputSize = `${parseFloat(originalSize) * scaleFactor}px`;
            input.style.fontSize = newInputSize;
            // Adjust padding for input elements
            const originalPadding = input.getAttribute('data-original-padding') || '8px';
            const newPadding = `${parseFloat(originalPadding) * scaleFactor}px`;
            input.style.padding = newPadding;
        });

        // Update profile button
        const profileBtn = document.querySelector('.profile-btn');
        if (profileBtn) {
            const originalSize = profileBtn.getAttribute('data-original-size') || '45px';
            const newBtnSize = `${parseFloat(originalSize) * scaleFactor}px`;
            profileBtn.style.width = newBtnSize;
            profileBtn.style.height = newBtnSize;
        }

        // Update profile icon
        const profileIcon = document.querySelector('.profile-icon');
        if (profileIcon) {
            const originalSize = profileIcon.getAttribute('data-original-size') || '20px';
            const newIconSize = `${parseFloat(originalSize) * scaleFactor}px`;
            profileIcon.style.fontSize = newIconSize;
        }

        // Update dark mode button position
        const darkModeBtn = document.querySelector('.toggle-mode');
        if (darkModeBtn) {
            const originalTop = darkModeBtn.getAttribute('data-original-top') || '120px';
            const newTop = `${parseFloat(originalTop) + (12 * scaleFactor)}px`;
            darkModeBtn.style.top = newTop;
        }

        // Update panel elements
        const panels = document.querySelectorAll('.panel');
        panels.forEach(panel => {
            // Update panel padding
            const originalPadding = panel.getAttribute('data-original-padding') || '50px 40px';
            const [topPadding, sidePadding] = originalPadding.split(' ').map(p => parseFloat(p));
            const newTopPadding = `${topPadding * scaleFactor}px`;
            const newSidePadding = `${sidePadding * scaleFactor}px`;
            panel.style.padding = `${newTopPadding} ${newSidePadding}`;

            // Update panel border radius
            const originalRadius = panel.getAttribute('data-original-radius') || '25px';
            const newRadius = `${parseFloat(originalRadius) * scaleFactor}px`;
            panel.style.borderRadius = newRadius;

            // Update panel heading
            const panelHeading = panel.querySelector('h2');
            if (panelHeading) {
                const originalHeadingSize = panelHeading.getAttribute('data-original-size') || '36px';
                const newHeadingSize = `${parseFloat(originalHeadingSize) * scaleFactor}px`;
                panelHeading.style.fontSize = newHeadingSize;
            }

            // Update panel paragraph
            const panelParagraph = panel.querySelector('p');
            if (panelParagraph) {
                const originalParaSize = panelParagraph.getAttribute('data-original-size') || '18px';
                const newParaSize = `${parseFloat(originalParaSize) * scaleFactor}px`;
                panelParagraph.style.fontSize = newParaSize;
            }

            // Update panel buttons
            const panelButtons = panel.querySelectorAll('button');
            panelButtons.forEach(button => {
                const originalBtnSize = button.getAttribute('data-original-size') || '16px';
                const newBtnSize = `${parseFloat(originalBtnSize) * scaleFactor}px`;
                button.style.fontSize = newBtnSize;
                
                // Update button padding
                const originalBtnPadding = button.getAttribute('data-original-padding') || '14px 0';
                const [btnTopPadding, btnSidePadding] = originalBtnPadding.split(' ').map(p => parseFloat(p));
                const newBtnTopPadding = `${btnTopPadding * scaleFactor}px`;
                const newBtnSidePadding = `${btnSidePadding * scaleFactor}px`;
                button.style.padding = `${newBtnTopPadding} ${newBtnSidePadding}`;
            });
        });

        // Save the new size
        localStorage.setItem('fontSize', size);
    },

    // Store original sizes when elements are created
    storeOriginalSizes() {
        // Store textarea sizes
        const textareas = document.querySelectorAll('textarea');
        textareas.forEach(textarea => {
            if (!textarea.hasAttribute('data-original-size')) {
                const computedSize = getComputedStyle(textarea).fontSize;
                textarea.setAttribute('data-original-size', computedSize);
            }
        });

        // Store select sizes and padding
        const selects = document.querySelectorAll('select');
        selects.forEach(select => {
            if (!select.hasAttribute('data-original-size')) {
                const computedSize = getComputedStyle(select).fontSize;
                select.setAttribute('data-original-size', computedSize);
            }
            if (!select.hasAttribute('data-original-padding')) {
                const computedPadding = getComputedStyle(select).padding;
                select.setAttribute('data-original-padding', computedPadding);
            }
        });

        // Store input sizes and padding
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            if (!input.hasAttribute('data-original-size')) {
                const computedSize = getComputedStyle(input).fontSize;
                input.setAttribute('data-original-size', computedSize);
            }
            if (!input.hasAttribute('data-original-padding')) {
                const computedPadding = getComputedStyle(input).padding;
                input.setAttribute('data-original-padding', computedPadding);
            }
        });

        // Store profile button size
        const profileBtn = document.querySelector('.profile-btn');
        if (profileBtn && !profileBtn.hasAttribute('data-original-size')) {
            const computedSize = getComputedStyle(profileBtn).width;
            profileBtn.setAttribute('data-original-size', computedSize);
        }

        // Store profile icon size
        const profileIcon = document.querySelector('.profile-icon');
        if (profileIcon && !profileIcon.hasAttribute('data-original-size')) {
            const computedSize = getComputedStyle(profileIcon).fontSize;
            profileIcon.setAttribute('data-original-size', computedSize);
        }

        // Store dark mode button position
        const darkModeBtn = document.querySelector('.toggle-mode');
        if (darkModeBtn && !darkModeBtn.hasAttribute('data-original-top')) {
            const computedTop = getComputedStyle(darkModeBtn).top;
            darkModeBtn.setAttribute('data-original-top', computedTop);
        }

        // Store panel sizes and styles
        const panels = document.querySelectorAll('.panel');
        panels.forEach(panel => {
            if (!panel.hasAttribute('data-original-padding')) {
                const computedPadding = getComputedStyle(panel).padding;
                panel.setAttribute('data-original-padding', computedPadding);
            }
            if (!panel.hasAttribute('data-original-radius')) {
                const computedRadius = getComputedStyle(panel).borderRadius;
                panel.setAttribute('data-original-radius', computedRadius);
            }

            // Store panel heading size
            const panelHeading = panel.querySelector('h2');
            if (panelHeading && !panelHeading.hasAttribute('data-original-size')) {
                const computedSize = getComputedStyle(panelHeading).fontSize;
                panelHeading.setAttribute('data-original-size', computedSize);
            }

            // Store panel paragraph size
            const panelParagraph = panel.querySelector('p');
            if (panelParagraph && !panelParagraph.hasAttribute('data-original-size')) {
                const computedSize = getComputedStyle(panelParagraph).fontSize;
                panelParagraph.setAttribute('data-original-size', computedSize);
            }

            // Store panel button sizes and padding
            const panelButtons = panel.querySelectorAll('button');
            panelButtons.forEach(button => {
                if (!button.hasAttribute('data-original-size')) {
                    const computedSize = getComputedStyle(button).fontSize;
                    button.setAttribute('data-original-size', computedSize);
                }
                if (!button.hasAttribute('data-original-padding')) {
                    const computedPadding = getComputedStyle(button).padding;
                    button.setAttribute('data-original-padding', computedPadding);
                }
            });
        });
    }
};

// Initialize font size on page load
document.addEventListener('DOMContentLoaded', () => {
    FontSizeManager.storeOriginalSizes();
    FontSizeManager.init();
});

// Handle dynamically added elements
const observer = new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
        if (mutation.addedNodes.length) {
            FontSizeManager.storeOriginalSizes();
            const savedSize = localStorage.getItem('fontSize');
            if (savedSize) {
                FontSizeManager.updateFontSize(savedSize);
            }
        }
    });
});

observer.observe(document.body, {
    childList: true,
    subtree: true
}); 