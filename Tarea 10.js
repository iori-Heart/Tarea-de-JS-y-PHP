function invertirNumero(n) {
  let invertido = 0;
  let signo = Math.sign(n);
  n = Math.abs(n);
  while (n > 0) {
    let digito = n % 10;
    invertido = invertido * 10 + digito;
    n = Math.floor(n / 10);
  }
  return invertido * signo;
}

console.log(invertirNumero(123));   
console.log(invertirNumero(-987)); 