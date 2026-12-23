"""Herramientas comunes de las pruebas. Todo ocurre en la copia local que levanta preparar.sh: nunca contra el sitio publicado."""
import requests,re,json,hashlib,time,subprocess,html,sys,threading,os
from urllib.parse import *
B='http://127.0.0.1:8088';K='http://127.0.0.1:8099';S=os.environ.get('PRUEBAS_DIR','/tmp/estetica-pruebas');SOCK=os.environ.get('PRUEBAS_SOCK','/run/mysqld/mysqld.sock')
INT='test_integrity_LOCAL';EV='test_events_LOCAL'
bad=0;n=0
def ok(name,c,info=''):
    global bad,n;n+=1
    if not c:bad+=1
    print(('  ok  ' if c else ' FALLA ')+name+('' if c else '  -> '+str(info)[:400]))
def sec(t):print('\n## '+t)
def q(sql,one=True):
    r=subprocess.run(['mariadb','-S',SOCK,'pruebas','-N','-B','-e',"set time_zone='-05:00';"+sql],capture_output=True,text=True)
    if r.returncode:raise Exception(r.stderr)
    L=[l.split('\t') for l in r.stdout.splitlines()]
    return (L[0] if L else None) if one else L
def order(num,c='payment_status,status'):return q(f"select {c} from orders where order_number='{num}'")
def tok(s,p='/'):
    return html.unescape(re.search(r'name="_token" value="([^"]+)"',s.get(B+p).text).group(1))
class C(requests.Session):
    def __init__(s,p=''):super().__init__();s.p=p;s.t=tok(s,p+'/tienda/')
    def post2(s,u,d=None,**k):return s.post(B+s.p+u,data={'_token':s.t,**(d or {})},allow_redirects=False,**k)
i=0
def buy(m,prod=6,qty=1,entrega='recoger',c=None,p='',**x):
    global i;i+=1;c=c or C(p)
    c.post2('/carrito/agregar/',{'producto':prod,'cantidad':qty})
    d={'nombre':'Ana Prueba','email':f'c{i}@example.com','telefono':'3001234567','documento':'1036123456','entrega':entrega,'pago':m,'terminos':'1',**x}
    if entrega=='envio':d.update({'direccion':'Calle 1 # 1132-1000-2-3','departamento':'Antioquia','ciudad':'Rionegro'})
    r=c.post2('/finalizar-compra/',d)
    if r.status_code==302 and r.headers['Location'].endswith('/finalizar-compra/'):r=c.post2('/finalizar-compra/',d)
    o=q("select order_number from orders order by id desc limit 1");q("update orders set ip='z'")
    return c,(o[0] if o else None),r
def tx(id,ref,st,amt,t='CARD',cur='COP',**k):
    k.setdefault('merchant',{'id':'pub_test_LOCALpublica','name':'Local'});d={'id':id,'reference':ref,'status':st,'amount_in_cents':amt,'currency':cur,'payment_method_type':t,'status_message':None,**k}
    requests.post(K+'/tx',json=d);return d
def ev(d,secret=EV,env='test',ts=None,name='transaction.updated'):
    ts=ts or int(time.time()*1000)+ev.k;ev.k+=1
    pr=['transaction.id','transaction.status','transaction.amount_in_cents']
    ck=hashlib.sha256((''.join(str(d[x.split('.')[1]]) for x in pr)+str(ts)+secret).encode()).hexdigest()
    return {'event':name,'data':{'transaction':d},'environment':env,'signature':{'properties':pr,'checksum':ck.upper()},'timestamp':ts}
ev.k=0
def hook(p):return requests.post(B+'/pago/wompi/eventos/',json=p).status_code
def mode(**k):requests.post(K+'/mode',json=k)
def stock(p=6):return int(q(f'select stock from products where id={p}')[0])
def page(c,num,p=''):return c.get(B+p+f'/pedido/{num}/').text
def ref(num):return order(num,'payment_reference')[0]
def cents(num):return int(round(float(order(num,'total')[0])*100))
def pay(c,num):return c.post2(f'/pedido/{num}/pagar/')
def is_checkout(r):return r.status_code in(302,303) and r.headers['Location'].startswith('https://checkout.wompi.co/p/')
def env(on=True,**o):
    f=S+'/site/.env'
    if not on:
        if os.path.exists(f):os.remove(f)
        return
    d={'WOMPI_PUBLIC_KEY':'pub_test_LOCALpublica','WOMPI_PRIVATE_KEY':'prv_test_LOCALprivada','WOMPI_INTEGRITY_SECRET':INT,'WOMPI_EVENTS_SECRET':EV,**o}
    open(f,'w').write('\n'.join(f'{k}={v}' for k,v in d.items()))
def setting(k,v):q(f"insert into settings(setting_key,setting_value) values('{k}','{v}') on duplicate key update setting_value='{v}'")
def cron():return subprocess.run(['php',S+'/site/public_html/app/cron.php'],capture_output=True,text=True)
def mails():
    import glob;return ''.join(open(f,errors='replace').read() for f in glob.glob(S+'/site/public_html/storage/logs/*mail*')+glob.glob(S+'/site/public_html/storage/logs/*corr*'))

from concurrent.futures import ThreadPoolExecutor
MIO='pub_test_LOCALpublica'
_tx=tx
def tx(id,ref,st,amt,t='CARD',cur='COP',merchant=MIO,**k):
    if merchant:k['merchant']={'id':merchant,'name':'Comercio'}
    return _tx(id,ref,st,amt,t,cur,**k)
def admin(mail='admin@example.com',pw='clave-local-123'):
    a=requests.Session()
    if q("select count(*) from users where role='admin'")[0]=='0':
        t=tok(a,'/admin/configuracion-inicial/');a.post(B+'/admin/configuracion-inicial/',data={'_token':t,'nombre':'Admin Local','email':mail,'password':pw,'password_confirmation':pw,'clave_instalacion':'clave-local-de-prueba'});return a
    t=tok(a,'/admin/ingresar/');a.post(B+'/admin/ingresar/',data={'_token':t,'email':mail,'password':pw});return a
def T(s,p='/'):return tok(s,p)
def cliente(mail,pw='clave-cliente-1',name='Cliente Uno'):
    c=C();q("delete from login_attempts");r=c.post2('/mi-cuenta/registro/',{'nombre':name,'email':mail,'telefono':'3000000000','password':pw,'password_confirmation':pw,'terminos':'1'});c.t=tok(c,'/tienda/');return c
def dentro(s):return s.get(B+'/mi-cuenta/',allow_redirects=False).status_code==200
def adentro(s):return s.get(B+'/admin/',allow_redirects=False).status_code==200
def limpia():q("delete from login_attempts")
