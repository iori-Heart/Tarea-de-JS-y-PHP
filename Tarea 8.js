function piramide(n) {
  for (let i = 1; i <= n; i++) {
    let espacios = " ".repeat(n - i);
    let estrellas = "*".repeat(2 * i - 1);
    console.log(espacios + estrellas);
  }
}

piramide(5);
/*
    *
   ***
  *****
 *******
*********
*/