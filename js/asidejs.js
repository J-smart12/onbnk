 
  const accountx =document.querySelector(".accounts");
  const accountxdiv =document.querySelector(".accountsxdiv");

  function displayasidetags(who) {
    // Select the accounts div
         const accountsDiv = document.querySelector(`.${who}`);

    // Toggle display
    if (accountsDiv.style.display === "flex") {
      accountsDiv.style.display = "none";
    } else {
      accountsDiv.style.display = "flex";
    }
    }
   
  

  // Optional: close aside if clicking outside
  document.addEventListener("click", (e) => {
    const accountsDiv = document.querySelector(".accountsxdiv");
    const accountsLink = document.querySelector(".accounts");

    if (!accountsDiv.contains(e.target) && e.target !== accountsLink) {
      accountsDiv.style.display = "none";
    }
  });

  document.addEventListener("click", (e) => {
    const accountsDiv = document.querySelector(".accountsxdivtwo");
    const accountsLink = document.querySelector(".mortgages");

    if (!accountsDiv.contains(e.target) && e.target !== accountsLink) {
      accountsDiv.style.display = "none";
    }
  });

   document.addEventListener("click", (e) => {
    const accountsDiv = document.querySelector(".loans");
    const accountsLink = document.querySelector(".loan");

    if (!accountsDiv.contains(e.target) && e.target !== accountsLink) {
      accountsDiv.style.display = "none";
    }
  });

   document.addEventListener("click", (e) => {
    const accountsDiv = document.querySelector(".creditcards");
    const accountsLink = document.querySelector(".creditcard");

    if (!accountsDiv.contains(e.target) && e.target !== accountsLink) {
      accountsDiv.style.display = "none";
    }
  });

    document.addEventListener("click", (e) => {
    const accountsDiv = document.querySelector(".savings");
    const accountsLink = document.querySelector(".saving");

    if (!accountsDiv.contains(e.target) && e.target !== accountsLink) {
      accountsDiv.style.display = "none";
    }
  });
    document.addEventListener("click", (e) => {
    const accountsDiv = document.querySelector(".investments");
    const accountsLink = document.querySelector(".investment");

    if (!accountsDiv.contains(e.target) && e.target !== accountsLink) {
      accountsDiv.style.display = "none";
    }
  });
   document.addEventListener("click", (e) => {
    const accountsDiv = document.querySelector(".insurances");
    const accountsLink = document.querySelector(".insurance");

    if (!accountsDiv.contains(e.target) && e.target !== accountsLink) {
      accountsDiv.style.display = "none";
    }
  });

    document.addEventListener("click", (e) => {
    const accountsDiv = document.querySelector(".waytobanks");
    const accountsLink = document.querySelector(".waytobank");

    if (!accountsDiv.contains(e.target) && e.target !== accountsLink) {
      accountsDiv.style.display = "none";
    }
  });

   document.addEventListener("click", (e) => {
    const accountsDiv = document.querySelector(".helpandsupports");
    const accountsLink = document.querySelector(".helpandsupport");

    if (!accountsDiv.contains(e.target) && e.target !== accountsLink) {
      accountsDiv.style.display = "none";
    }
  });