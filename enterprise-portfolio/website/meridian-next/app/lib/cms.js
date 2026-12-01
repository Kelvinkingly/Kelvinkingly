import fallback from '../content.json';
// Trusted administrator configuration only. Expected response: four dictionaries, 14 strings each.
export function validateCatalogue(value) {
  const languages=['en','fr','pt','ar'];
  if (!value || !languages.every(l=>Array.isArray(value[l]) && value[l].length===14 && value[l].every(v=>typeof v==='string' && v.length<=2000))) throw new Error('Invalid CMS catalogue');
  return Object.fromEntries(languages.map(l=>[l,value[l]]));
}
export async function getCatalogue(){
 const endpoint=process.env.CMS_CATALOGUE_URL;
 if(!endpoint)return {catalogue:fallback,source:'bundled sample'};
 const url=new URL(endpoint);if(url.protocol!=='https:'||url.username||url.password)throw new Error('CMS endpoint must be HTTPS');
 const response=await fetch(url,{headers:process.env.CMS_READ_TOKEN?{Authorization:`Bearer ${process.env.CMS_READ_TOKEN}`}:{},redirect:'error',cache:'no-store',signal:AbortSignal.timeout(8000)});
 if(!response.ok)throw new Error('CMS request failed');
 return {catalogue:validateCatalogue(await response.json()),source:'configured CMS'};
}
