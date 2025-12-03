function cajero(monto) {
  let billetes = [100, 50, 20, 10, 5, 1];
  let resultado = {};
  for (let b of billetes) {
    let cantidad = Math.floor(monto / b);
    if (cantidad > 0) {
      resultado[b] = cantidad;
      monto -= cantidad * b;
    }
  }
  return resultado;
}

console.log(cajero(286)); 