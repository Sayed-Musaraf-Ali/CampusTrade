function handleFile(input) {
  const file = input.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function (e) {
      document.getElementById("imageData").value = e.target.result;
      const previewImg = document.getElementById("previewImg");
      previewImg.src = e.target.result;
      previewImg.style.display = "block";
      document.getElementById("uploadText").innerText = "Image Selected!";
    };
    reader.readAsDataURL(file);
  }
}
