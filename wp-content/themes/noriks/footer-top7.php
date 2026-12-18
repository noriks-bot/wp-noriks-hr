<?php /** Noga samo za NORIKS TOP7. */ ?>
<footer class="t7-foot">
  <div class="t7-w t7-foot-g">
    <div>
      <?php echo noriks_top7_logo(); ?>
      <p class="t7-foot-h">Sedem naravnih sestavin.<br><em>Navada za vsak dan.</em></p>
      <p class="t7-znacke"><span><?php echo t7_ico( 'kljuka' ); ?>7 sestavin</span><span><?php echo t7_ico( 'kljuka' ); ?>Brez dodanega sladkorja*</span></p>
      <small>*Vsebuje sladkorje, ki so naravno prisotni v sadju.</small>
      <p><a class="t7-btn" href="<?php echo esc_url( noriks_top7_izdelek_url() ); ?>">Kupite TOP7 <?php echo t7_ico( 'puscica' ); ?></a></p>
    </div>
    <div><h4>Nakup</h4><a href="<?php echo esc_url( noriks_top7_izdelek_url() ); ?>">Noriks TOP7</a><a href="<?php echo esc_url( noriks_top7_domaca_url() ); ?>">Domov</a><a href="<?php echo esc_url( wc_get_cart_url() ); ?>">Košarica</a></div>
    <div><h4>Vsebina</h4><a href="<?php echo esc_url( noriks_top7_izdelek_url() ); ?>#t7-sestavine">Sestavine</a><a href="<?php echo esc_url( noriks_top7_izdelek_url() ); ?>#t7-nacini">Priprava</a><a href="<?php echo esc_url( noriks_top7_izdelek_url() ); ?>#t7-vprasanja">Vprašanja</a></div>
    <div><h4>Pomoč</h4><a href="mailto:info@noriks.com">info@noriks.com</a><span class="t7-jezik"><?php echo t7_ico( 'globus' ); ?>SI · EUR · SL</span></div>
  </div>
  <div class="t7-foot-veliko" aria-hidden="true">TOP7</div>
  <div class="t7-foot-dno">© <?php echo esc_html( gmdate( 'Y' ) ); ?> NORIKS. Vse pravice pridržane.</div>
</footer>
</div><!-- #page -->
<?php wp_footer(); ?>
</body>
</html>
