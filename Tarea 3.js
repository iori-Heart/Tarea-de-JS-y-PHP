function contarDigitos(n) {
  if (n === 0) return 1;
  let contador = 0;
  n = Math.abs(n); 
  while (n > 0) {
    contador++;
    n = Math.floor(n / 10);
  }
  return contador;
}

console.log(contarDigitos(12345)); 
console.log(contarDigitos(-987));  