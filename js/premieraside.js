 
  // ...existing code...
  const accountx = document.querySelector(".accounts");
  const accountxdiv = document.querySelector(".accountsxdiv");

  function displayasidetags(who) {
    const accountsDiv = document.querySelector(`.${who}`);
    if (!accountsDiv) return; // guard

    // Toggle display
    accountsDiv.style.display = accountsDiv.style.display === "flex" ? "none" : "flex";
  }

  // Utility to safely hide an element if it exists
  function safeHide(selector) {
    const el = document.querySelector(selector);
    if (el) el.style.display = 'none';
  }

  // Map of panel selector -> trigger selector
  const panels = [
    { panel: '.accountsxdiv', trigger: '.accounts' },
    { panel: '.accountsxdivtwo', trigger: '.mortgages' },
    { panel: '.loans', trigger: '.loan' },
    { panel: '.creditcards', trigger: '.creditcard' },
    { panel: '.savings', trigger: '.saving' },
    { panel: '.investments', trigger: '.investment' },
    { panel: '.insurances', trigger: '.insurance' },
    { panel: '.waytobanks', trigger: '.waytobank' },
    { panel: '.helpandsupports', trigger: '.helpandsupport' }
  ];

  // Global click handler to close panels when clicking outside
  document.addEventListener('click', (e) => {
    panels.forEach(({ panel, trigger }) => {
      const panelEl = document.querySelector(panel);
      const triggerEl = document.querySelector(trigger);

      // If panel doesn't exist, skip
      if (!panelEl) return;

      // If click is inside the panel or on the trigger, do nothing
      if (panelEl.contains(e.target) || (triggerEl && (e.target === triggerEl || triggerEl.contains(e.target)))) return;

      // Otherwise hide the panel
      panelEl.style.display = 'none';
    });
  });