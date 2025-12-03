function numerosPerfectos(limite) {
  let perfectos = [];
  for (let n = 2; n <= limite; n++) {
    let suma = 1;
    for (let i = 2; i <= n / 2; i++) {
      if (n % i === 0) suma += i;
    }
    if (suma === n) perfectos.push(n);
  }
  return perfectos;
}

console.log(numerosPerfectos(1000));