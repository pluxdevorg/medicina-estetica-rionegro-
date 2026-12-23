"""XSS, inyección SQL, parámetros raros, redirecciones y archivos maliciosos. Ver README.md."""
from comun import *
import comun as _b,sys,io,struct,zlib
from bs4 import BeautifulSoup as BS
env();setting('wompi_enabled','1');setting('reviews_require_purchase','0');setting('reviews_auto_approve','1');q('update products set stock=9999 where id=6');a=admin()
XSS='"><script>window.PWN=1</script><img src=x onerror=PWN=2>\'};alert(1)//'
sec('XSS ALMACENADO')
limpia();c=cliente('xss@example.com',name=XSS[:140]);c.t=tok(c,'/mi-cuenta/datos/');c.post2('/mi-cuenta/datos/',{'nombre':XSS,'telefono':XSS[:38],'documento':XSS[:38],'direccion':XSS,'ciudad':XSS,'departamento':XSS})
c.post2('/carrito/agregar/',{'producto':6});c.post2('/finalizar-compra/',{'nombre':XSS,'email':'xss@example.com','telefono':'3001234567'+XSS[:20],'documento':XSS[:38],'entrega':'recoger','pago':'transferencia','terminos':'1','notas':XSS,'direccion':XSS})
num,oid=q("select order_number,id from orders order by id desc limit 1");uid=q("select id from users where email='xss@example.com'")[0]
c.post2('/producto/'+q('select slug from products where id=6')[0]+'/resena/',{'calificacion':'5','titulo':XSS,'comentario':XSS+' muy bueno todo'})
c.post2('/contacto/enviar/',{'nombre':XSS,'celular':XSS[:38],'email':'','mensaje':XSS,'acepto':'1','origen':'/'+XSS});mid=(q("select max(id) from contact_messages") or ['0'])[0]
def malo(s,u):
    t=s.get(B+u).text;d=BS(t,'html.parser');return [u] if any('PWN' in (x.string or '') and 'window.PWN=1' in (x.string or '') and x.get('type')!='application/ld+json' for x in d.select('script')) or d.select('[onerror]') or re.search(r'application/ld\+json">[^<]*</script><img',t) else []
bad=[]
for u in (f'/pedido/{num}/','/mi-cuenta/','/mi-cuenta/datos/','/mi-cuenta/pedidos/','/mi-cuenta/resenas/','/producto/'+q('select slug from products where id=6')[0]+'/','/','/carrito/','/finalizar-compra/'):bad+=malo(c,u)
for u in ('/admin/','/admin/pedidos/',f'/admin/pedidos/{oid}/',f'/admin/pedidos/{oid}/imprimir/','/admin/clientes/',f'/admin/clientes/{uid}/','/admin/resenas/?estado=todas','/admin/mensajes/',f'/admin/mensajes/{mid}/','/admin/transacciones/'):bad+=malo(a,u)
ok('datos con código malicioso se muestran como texto en 19 páginas',not bad,bad)
bad=[]
for u in ('/buscar/?q=','/tienda/?q=','/tienda/?marca=','/tienda/?orden=','/servicios-medicina-estetica-rionegro/?q=','/servicios-medicina-estetica-rionegro/?categoria=','/mi-cuenta/ingresar/?volver=','/en/buscar/?q=','/mapa-corporal/?zona=','/blog/?pagina='):bad+=malo(requests.Session(),u+quote(XSS))
for u in ('/admin/pedidos/?q=','/admin/clientes/?q=','/admin/inventario/?q=','/admin/servicios/?q=','/admin/resenas/?q=','/admin/transacciones/?q=','/admin/envios/?probar_ciudad=','/admin/productos/?orden='):bad+=malo(a,u+quote(XSS))
ok('XSS reflejado en 18 buscadores y filtros',not bad,bad)
t=tok(a,'/admin/blog/nuevo/');P=['<p onclick=PWN()>x</p>','<a href="java\tscript:PWN()">x</a>','<a href="&#106;avascript:PWN()">x</a>','<svg/onload=PWN()>','<img src=x onerror=PWN()>','<iframe srcdoc="<script>PWN()</script>">','<math><mtext></p><style><img src=x onerror=PWN()>','<a href="data:text/html,<script>PWN()</script>">x</a>','<p style="background:url(javascript:PWN())">x</p>','<noscript><p title="</noscript><img src=x onerror=PWN()>">']
a.post(B+'/admin/blog/nuevo/',data={'_token':t,'_form':'blog','title':'San','content_html':''.join(P),'is_active':'1','published_at':'2026-01-01T00:00'});h=q("select content_html from blog_posts where title='San'")
h=h[0] if h else '';d=BS(h,'html.parser');ok('editor del panel limpia HTML peligroso',h and not d.select('script,svg,iframe,math,style,[onclick],[onerror],[onload],[style]') and not [x for x in d.select('a[href]') if re.sub(r'\s','',x['href']).lower().startswith(('java','data'))],h)
sec('INYECCIÓN SQL Y PARÁMETROS RAROS')
SQ=["'","\\","1' OR '1'='1","1) OR 1=1-- -","' UNION SELECT 1,2,3-- -","1;DROP TABLE users","%' AND SLEEP(2)-- -","0x27","\u0000","'||(select sleep(2))||'","á"*2000,"-1","99999999999999999999","1e9","NaN"]
G=['/tienda/?q=','/tienda/?marca=','/tienda/?orden=','/tienda/?tipo=','/tienda/?pagina=','/tienda/?precio_min=','/tienda/?precio_max=','/tienda/categoria/','/producto/','/producto/skin-luminous/?opcion=','/buscar/?q=','/blog/','/blog/?pagina=','/pedido/','/servicios-medicina-estetica-rionegro/?categoria=','/servicios-medicina-estetica-rionegro/?q=','/pago/wompi/retorno/?id=','/mi-cuenta/restablecer/?token=a&email=','/']
GA=['/admin/pedidos/?q=','/admin/pedidos/?estado=','/admin/pedidos/?desde=','/admin/pedidos/?pagina=','/admin/clientes/?orden=','/admin/clientes/?q=','/admin/clientes/?dir=','/admin/servicios/?orden=','/admin/servicios/?dir=','/admin/servicios/?q=','/admin/servicios/?f_category_id=','/admin/servicios/?f_venta=','/admin/inventario/?tipo=','/admin/transacciones/?estado=','/admin/resenas/?producto=','/admin/resenas/?estado=','/admin/envios/?probar_dep=','/admin/servicios/','/admin/']
z=C();bad=[];lento=[]
def prueba(j):
    s,u=j;t0=time.time()
    try:r=s.get(B+u,allow_redirects=False,timeout=20)
    except Exception as e:return (u[:60],str(e)[:40])
    dt=time.time()-t0
    if r.status_code>=500 or 'SQLSTATE' in r.text or dt>2:return (u[:70],r.status_code,round(dt,1))
J=[(z,g+quote(s)+('' if '?' in g else '/')) for g in G for s in SQ]+[(z,g[:-1]+'[]=x') for g in G if g.endswith('=')]
J2=[(a,g+quote(s)+('' if '?' in g else '/')) for g in GA for s in SQ]+[(a,g[:-1]+'[]=x') for g in GA if g.endswith('=')]
H=[(requests.Session(),u) for _,u in J];H=[(H[i%10][0],J[i][1]) for i in range(len(J))]
with ThreadPoolExecutor(8) as ex:bad=[x for x in ex.map(prueba,H) if x]
bad+=[x for x in map(prueba,J2) if x]
ok(f'{len(J)+len(J2)} direcciones con ataques SQL y valores raros: sin errores ni demoras',not bad,bad[:12])
F={'/carrito/agregar/':['producto','cantidad'],'/carrito/eliminar/':['producto'],'/carrito/cupon/':['cupon'],'/favoritos/alternar/':['producto'],'/envios/cotizar/':['departamento','ciudad','entrega'],'/contacto/enviar/':['nombre','celular','email','mensaje','origen'],'/mi-cuenta/ingresar/':['email','password'],'/mi-cuenta/ingresar/codigo/':['email'],'/mi-cuenta/recuperar/':['email'],'/finalizar-compra/':['nombre','email','telefono','documento','direccion','ciudad','departamento','notas','pago','entrega'],'/mi-cuenta/datos/':['nombre','telefono','documento','direccion','ciudad','departamento','password_actual','password_nueva']}
base={'nombre':'Ana Pérez','email':'fz@example.com','telefono':'3001234567','celular':'3001234567','mensaje':'hola','acepto':'1','origen':'/','password':'clave-12345','pago':'transferencia','entrega':'recoger','terminos':'1','producto':'6','cantidad':'1'}
bad=[];n=0;c.t=tok(c,'/tienda/');c.post2('/carrito/agregar/',{'producto':6})
for u,fs in F.items():
    for f in fs:
        for s in SQ+[None]:
            if n%25==0:q("delete from login_attempts;delete from contact_messages;delete from login_codes;update orders set ip='z',customer_email='z',payment_status='rechazado'");c.t=tok(c,'/tienda/')
            n+=1;d={k:v for k,v in base.items() if k!=f};d[f if s is not None else f+'[]']=s if s is not None else 'x'
            t0=time.time();r=c.post2(u,d);dt=time.time()-t0
            if r.status_code>=500 or dt>2:bad.append((u,f,str(s)[:20],r.status_code,round(dt,1)))
ok(f'{n} formularios con valores maliciosos: sin error 500 ni demoras',not bad,bad[:15]);ok('la tabla de usuarios sigue intacta',int(q('select count(*) from users')[0])>=2)
sec('REDIRECCIONES Y CABECERAS')
bad=[]
for v in ('//evil.com','https://evil.com','/\\evil.com','/%0d%0aSet-Cookie:x=1','/\tevil','///evil.com'):
    s=C();r=s.post2('/contacto/enviar/',{'nombre':'','origen':v});L=r.headers.get('Location','')
    if not L.startswith('/') or L.startswith(('//','/\\')) or 'x' in r.cookies:bad.append((v,L))
    limpia();s=C();s.get(B+'/mi-cuenta/ingresar/?volver='+quote(v));s.post2('/mi-cuenta/ingresar/',{'email':'xss@example.com','password':'clave-cliente-1'});
r=requests.get(B+'//evil.com/x',allow_redirects=False);bad+=[r.headers.get('Location')] if r.headers.get('Location','').startswith(('//','http')) and 'evil' in r.headers['Location'] else []
ok('no se puede usar el sitio para redirigir a otro dominio',not bad,bad)
s=C();s.headers['Host']='evil.com';limpia();s.post2('/mi-cuenta/recuperar/',{'email':'xss@example.com'});ok('enlace de recuperación no usa el dominio del atacante','evil.com' not in mails())
sec('ARCHIVOS')
def png(w,h):
    k=lambda t,d:struct.pack('>I',len(d))+t+d+struct.pack('>I',zlib.crc32(t+d));return b'\x89PNG\r\n\x1a\n'+k(b'IHDR',struct.pack('>IIBBBBB',w,h,1,0,0,0,0))+k(b'IDAT',zlib.compress(b'\0'*((w//8+1)*h),9))+k(b'IEND',b'')
def sube(nm,data,ty='image/png'):
    t=tok(a,'/admin/equipo/nuevo/');q("delete from team_members where name='SUB'")
    r=a.post(B+'/admin/equipo/nuevo/',data={'_token':t,'_form':'equipo','name':'SUB'},files={'photo':(nm,data,ty)});x=q("select photo from team_members where name='SUB'");return r.status_code,(x[0] if x else None)
G1=b'GIF89a\x01\x00\x01\x00\x80\x00\x00\x00\x00\x00\xff\xff\xff!\xf9\x04\x01\x00\x00\x00\x00,\x00\x00\x00\x00\x01\x00\x01\x00\x00\x02\x02D\x01\x00;'
for nm,dt in (('x.php',b'<?php echo 1;'),('x.svg',b'<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"/>'),('x.png',b'<html><script>1</script>'),('x.phtml',b'\x89PNG\r\n\x1a\n<?php ?>')):
    r=sube(nm,dt);ok('rechaza '+nm,r[1] in(None,'NULL'),r)
r=sube('evil.php.gif',G1+b'<?php system($_GET[0]);?>');ok('imagen con PHP escondido queda como .gif, nunca .php',r[1] and r[1].endswith('.gif') and '.php' not in r[1],r)
r=sube('../../../app/x.png',png(20,20));ok('nombre con ../ no sale de la carpeta',r[1] and re.match(r'\d{4}/\d\d/[a-z0-9-]+\.png$',r[1]),r)
t0=time.time();r=sube('bomba.png',png(20000,20000));ok('U1 imagen "bomba" (400 megapíxeles en pocos KB) se rechaza sin tumbar el proceso',r[0]==200 and r[1] in(None,'NULL'),(r,round(time.time()-t0,1)))
print('%d/%d'%(_b.n-_b.bad,_b.n))
sys.exit(1 if _b.bad else 0)
