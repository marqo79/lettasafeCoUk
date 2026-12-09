function printDiv(divId,id) {
 
  const content = document.getElementById(divId).innerHTML;
  const styleOverride = `
    <style>
      .pcode2 {
        position: static !important;
        margin: 10px !important;
        right: auto !important;
      }
      body { background: #ffffff; }
    </style>
  `;

  const printWindow = window.open('', '', 'width=800,height=600');
  printWindow.document.write('<html><head><title>Order No: '+id+'</title>');
  
  // Copy existing stylesheets from current page (optional but helps)
  Array.from(document.styleSheets).forEach(sheet => {
    if(sheet.href) {
      printWindow.document.write(`<link rel="stylesheet" href="${sheet.href}" />`);
    }
  });
  
  printWindow.document.write(styleOverride);
  printWindow.document.write('</head><body>');
  printWindow.document.write(content);
  printWindow.document.write('</body></html>');

  printWindow.document.close();

  // Wait for images and styles to load before printing
  printWindow.onload = () => {
    printWindow.focus();
    printWindow.print();
    printWindow.close();
  };
}
