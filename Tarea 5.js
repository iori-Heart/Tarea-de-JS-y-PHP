function fibonacci(n) {
  let a = 0, b = 1;
  let serie = [];
  for (let i = 0; i < n; i++) {
    serie.push(a);
    let temp = a + b;
    a = b;
    b = temp;
  }
  return serie;
}

console.log(fibonacci(10)); 