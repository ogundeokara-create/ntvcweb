<script>

const slides = document.getElementById('slides');
const dots = document.querySelectorAll('.dot');

let index = 0;

function showSlide(i){
  slides.style.transform = `translateX(-${i*100}%)`;

  dots.forEach(dot => dot.classList.remove('active'));
  dots[i].classList.add('active');

  index = i;
}

dots.forEach(dot=>{
  dot.addEventListener('click',()=>{
    showSlide(parseInt(dot.dataset.index));
  });
});

setInterval(()=>{
  index=(index+1)%dots.length;
  showSlide(index);
},5000);


// Animated Counters

function animateCounter(el,target){

  let count=0;
  const increment=target/100;

  const interval=setInterval(()=>{

    count+=increment;

    if(count>=target){
      count=target;
      clearInterval(interval);
    }

    el.textContent=Math.floor(count)+"+";

  },30);

}

const stats=document.querySelectorAll('.stat h2');

const observer=new IntersectionObserver(entries=>{

  entries.forEach(entry=>{

    if(entry.isIntersecting){

      stats.forEach(stat=>{

        const target=parseInt(stat.getAttribute('data-target'));

        animateCounter(stat,target);

      });

      observer.disconnect();

    }

  });

},{threshold:0.5});

observer.observe(document.querySelector('.statistics'));

</script>

</body>
</html>