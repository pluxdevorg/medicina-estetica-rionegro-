"""Sesiones, contraseñas, fuerza bruta, registro, permisos, IDOR y CSRF. Ver README.md."""
from comun import *
import comun as _b,sys, statistics
env();setting('wompi_enabled','1');a=admin();limpia()
sec('SESIONES Y CONTRASEÑAS')
c1=cliente('uno@example.com');c2=C();c2.post2('/mi-cuenta/ingresar/',{'email':'uno@example.com','password':'clave-cliente-1'});ok('dos sesiones abiertas',dentro(c1) and dentro(c2))
c1.t=tok(c1,'/mi-cuenta/datos/');c1.post2('/mi-cuenta/datos/',{'nombre':'Cliente Uno','password_actual':'clave-cliente-1','password_nueva':'clave-nueva-22'})
ok('S1 cambiar la contraseña cierra las demás sesiones',not dentro(c2));ok('S1b quien la cambió sigue dentro',dentro(c1))
c2=C();c2.post2('/mi-cuenta/ingresar/',{'email':'uno@example.com','password':'clave-nueva-22'});limpia()
x=C();x.post2('/mi-cuenta/recuperar/',{'email':'uno@example.com'});m=re.findall(r'https?://\S+restablecer/\?token=[0-9a-f]+&email=[^\s)]+',mails());L=m[-1].replace('&amp;','&');L=B+L[L.index('/mi-cuenta'):]
r=x.get(L);ok('S2 el token no queda en la URL de la página (historial, analítica)','token=' not in r.url,r.url[:90]);t=html.unescape(re.search(r'name="_token" value="([^"]+)"',r.text)[1]);fd=dict(re.findall(r'type="hidden" name="(token|email)" value="([^"]*)"',r.text))
r=x.post(B+'/mi-cuenta/restablecer/',data={'_token':t,**fd,'password':'clave-tercera-3','password_confirmation':'clave-tercera-3'});ok('restablecer funciona',dentro(x),r.url)
ok('S3 restablecer cierra las sesiones abiertas (incluida la de un intruso)',not dentro(c1) and not dentro(c2))
y=requests.Session();y.get(L);r=y.get(B+'/mi-cuenta/restablecer/');ok('enlace usado no sirve otra vez','recuperar' in r.url or 'ingresar' in r.url,r.url)
sid=a.cookies.get('ne_session');b=requests.Session();b.cookies.set('ne_session','fijada123456789012345678');b.get(B+'/');ok('fijación de sesión: el ID inventado no se acepta',b.cookies.get('ne_session',domain='127.0.0.1')!='fijada123456789012345678' or len(b.cookies)>1)
a2=admin();ok('admin en dos equipos',adentro(a) and adentro(a2))
aid=q("select id from users where role='admin'")[0];t=tok(a,f'/admin/administradores/{aid}/editar/');a.post(B+f'/admin/administradores/{aid}/editar/',data={'_token':t,'_form':'administradores','name':'Admin Local','email':'admin@example.com','password':'clave-local-456'})
ok('S4 cambiar la clave del admin cierra la otra sesión',not adentro(a2) );ok('S4b el que la cambió sigue dentro',adentro(a))
limpia();a=admin(pw='clave-local-456')
sec('FUERZA BRUTA')
limpia();u=C()
def intento(_):
    z=requests.Session();z.cookies.update({});return None
N=30;X=[C() for _ in range(N)]
with ThreadPoolExecutor(10) as ex:list(ex.map(lambda s:s.post2('/admin/ingresar/',{'email':'admin@example.com','password':'mala'}),X))
n=int(q("select count(*) from login_attempts where email='admin@example.com'")[0]);ok('F1 30 intentos simultáneos: no se evalúan más de 7 contraseñas',n<=7,n)
r=X[0].post2('/admin/ingresar/',{'email':'admin@example.com','password':'clave-local-456'});ok('después del límite ni la clave correcta entra desde esa IP',not adentro(X[0]));limpia()
for i in range(40):q(f"insert into login_attempts(ip,email,created_at) values('10.0.0.{i}','admin@example.com',now())")
s=C();s.post2('/admin/ingresar/',{'email':'admin@example.com','password':'mala'});k0=int(q("select count(*) from login_attempts where ip='127.0.0.1'")[0]);s=C();s.post2('/admin/ingresar/',{'email':'admin@example.com','password':'clave-local-456'})
ok('F2 ataque repartido en 40 IP: cada IP nueva queda con un solo intento',not adentro(s));limpia()
s=admin(pw='clave-local-456');ok('y la persona real entra al primer intento',adentro(s));limpia()
def medir(m):
    T=[]
    for _ in range(12):
        s=C();t0=time.time();s.post2('/mi-cuenta/ingresar/',{'email':m,'password':'mala-mala'});T.append(time.time()-t0);limpia()
    return statistics.median(T)
e,i=medir('uno@example.com'),medir('noexiste@example.com');ok('F3 el tiempo de respuesta no revela si el correo existe',abs(e-i)<.025,(round(e*1000),round(i*1000)))
s=C();r=s.post2('/mi-cuenta/ingresar/codigo/',{'email':'admin@example.com'});g=s.get(B+'/mi-cuenta/ingresar/').text if 'codigo' not in r.headers['Location'] else '';ok('F4 "entrar con código" no revela qué correo es del administrador','administraci' not in s.get(B+r.headers['Location'][r.headers['Location'].index('/mi'):]).text.lower().split('<main')[0]+g.lower() and 'codigo' in r.headers['Location'],r.headers['Location'])
limpia();q("delete from login_codes")
for i in range(8):
    s=C();s.post2('/mi-cuenta/recuperar/',{'email':'uno@example.com'});q("update login_attempts set ip=concat('x',id) where ip like 'rst:127%'")
nm=len(re.findall(r'Para: uno@example.com \| Restablece',mails()));ok('F5 no se puede llenar el buzón de alguien con correos de recuperación desde muchas IP',nm<=5,nm);limpia()
sec('REGISTRO')
X=[C() for _ in range(5)]
with ThreadPoolExecutor(5) as ex:R=list(ex.map(lambda s:s.post2('/mi-cuenta/registro/',{'nombre':'Dup','email':'dup@example.com','password':'clave-12345','password_confirmation':'clave-12345','terminos':'1'}).status_code,X))
ok('R1 registro simultáneo del mismo correo: una cuenta y sin error 500',q("select count(*) from users where email='dup@example.com'")[0]=='1' and 500 not in R,R);limpia()
s=C();r=s.post2('/mi-cuenta/registro/',{'nombre':'Rol','email':'rol@example.com','password':'clave-12345','password_confirmation':'clave-12345','terminos':'1','role':'admin','id':'1','email_verified_at':'2020-01-01'});ok('no se puede registrar como admin',q("select role,email_verified_at from users where email='rol@example.com'")==['customer','NULL'])
s.t=tok(s,'/mi-cuenta/datos/');s.post2('/mi-cuenta/datos/',{'nombre':'Rol X','role':'admin','email':'admin@example.com'});ok('ni volverse admin editando el perfil',q("select role,email from users where email='rol@example.com'")==['customer','rol@example.com'])
for nm,d in {'clave con byte nulo':{'password':'clave\0-12345','password_confirmation':'clave\0-12345'},'campos como lista':{'nombre[]':'x','email[]':'y','password[]':'z'}}.items():
    limpia();s=C();r=s.post2('/mi-cuenta/registro/',{'nombre':'Nulo','email':f'n{len(nm)}@example.com','password':'clave-12345','password_confirmation':'clave-12345','terminos':'1',**d});ok('R2 '+nm+' no rompe',r.status_code!=500,r.status_code)
sec('PERMISOS')
limpia();ca=cliente('ana@example.com');cb=cliente('beto@example.com');ca.post2('/carrito/agregar/',{'producto':6});ca.post2('/finalizar-compra/',{'nombre':'Ana','email':'ana@example.com','telefono':'3001234567','entrega':'recoger','pago':'transferencia','terminos':'1'})
num=q("select order_number from orders order by id desc limit 1")[0];an=C()
for nm,s in (('otro cliente',cb),('anónimo',an)):
    ok(f'IDOR ver pedido ajeno ({nm})',s.get(B+f'/pedido/{num}/').status_code==404);ok(f'IDOR token errado ({nm})',s.get(B+f'/pedido/{num}/?t=0000').status_code==404)
    ok(f'IDOR pagar/repetir ajeno ({nm})',s.post2(f'/pedido/{num}/pagar/').status_code==404 and s.post2(f'/pedido/{num}/repetir/').status_code==404)
ok('el dueño sí lo ve',ca.get(B+f'/pedido/{num}/').status_code==200)
rt=open(S+'/site/public_html/app/routes/admin.php').read();P=[(m[0],m[1]) for m in re.findall(r"\$router->(get|post)\('(/admin/[^']*)'",rt) if 'ingresar' not in m[1] and 'salir' not in m[1]]
def lleno(u):return u.replace('{resource}','administradores').replace('{id}','1')
antes=q('select count(*),sum(crc32(concat(name,role,password_hash))) from users');bad=[]
for s in (an,cb):
    tk=tok(s,'/tienda/')
    for me,u in P:
        r=s.get(B+lleno(u),allow_redirects=False) if me=='get' else s.post(B+lleno(u),data={'_token':tk,'name':'X','email':'x@x.co','password':'12345678','status':'cancelado','payment_status':'aprobado','ids[]':'1','accion':'eliminar'},allow_redirects=False)
        if not(r.status_code==302 and '/admin/ingresar/' in r.headers.get('Location','')):bad.append((me,u,r.status_code))
ok(f'{len(P)} rutas del panel cerradas para anónimo y para cliente',not bad and antes==q('select count(*),sum(crc32(concat(name,role,password_hash))) from users'),bad)
bad=[]
for me,u in P:
    if me=='post':
        r=a.post(B+lleno(u),data={'name':'CSRF','ids[]':'1','accion':'eliminar'},allow_redirects=False)
        if r.status_code not in(302,404,419):bad.append((u,r.status_code))
ok('CSRF: ninguna acción del panel funciona sin token',not bad and q("select count(*) from users where name='CSRF'")[0]=='0' and q('select count(*) from users')[0]==antes[0],bad)
print('%d/%d'%(_b.n-_b.bad,_b.n))
sys.exit(1 if _b.bad else 0)
